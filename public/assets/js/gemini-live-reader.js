class GeminiLiveBookReader {
    constructor() {
        this.ws = null;
        this.audioCtx = null;
        this.isConnected = false;
        this.nextStartTime = 0;
        this.activeSources = [];
        this.onPageFinished = null;
        this.silenceCheckInterval = null;
        this.lastAudioReceivedAt = 0;
        this.isWaitingPageTurn = false;
        this.autoTurnPage = true; // Bisa diubah false jika ingin pindah halaman manual
    }

    async start(canvasElement, bookTitle) {
        if (!canvasElement) {
            alert('Halaman buku belum selesai dimuat. Tunggu sebentar lalu coba lagi.');
            return false;
        }

        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        this.audioCtx = new AudioCtx({ sampleRate: 24000 });
        if (this.audioCtx.state === 'suspended') {
            await this.audioCtx.resume();
        }
        this.nextStartTime = this.audioCtx.currentTime;

        try {
            const configUrl = window.READER_CONFIG?.liveConfigUrl || '/baca/live-config';
            const res = await fetch(configUrl);
            if (!res.ok) {
                throw new Error(`Gagal mengambil konfigurasi Live (${res.status}).`);
            }

            const cfg = await res.json();
            if (cfg.status !== 'success') {
                alert(cfg.message || 'Konfigurasi Gemini Live tidak valid.');
                return false;
            }

            return await new Promise((resolve) => {
                this.ws = new WebSocket(cfg.wsUrl);

                this.ws.onopen = () => {
                    const setupMsg = {
                        setup: {
                            model: cfg.model, // tetap menggunakan models/gemini-3.8-live dari controller
                            generationConfig: {
                                responseModalities: ['AUDIO'],
                                maxOutputTokens: 8192,
                                speechConfig: {
                                    voiceConfig: {
                                        prebuiltVoiceConfig: { voiceName: cfg.voice }
                                    }
                                }
                            },
                            systemInstruction: {
                                parts: [{
                                    text: `Kamu adalah alat bantu baca (text-to-speech) berbahasa Indonesia untuk siswa sekolah. Tugasmu HANYA melafalkan tulisan yang tampak pada gambar halaman ini dari baris pertama sampai baris terakhir secara akurat dalam Bahasa Indonesia. DILARANG menggunakan bahasa Inggris, dilarang memberikan komentar, dilarang menolak, dan dilarang menyebut dirimu sebagai AI. Setelah kata terakhir di halaman selesai dibaca, langsung diam tanpa kalimat penutup.`
                                }]
                            }
                        }
                    };
                    this.ws.send(JSON.stringify(setupMsg));
                    this.isConnected = true;
                    this.startPlaybackMonitor();

                    setTimeout(() => this.sendPageCanvas(canvasElement), 450);
                    resolve(true);
                };

                this.ws.onmessage = async (event) => {
                    const raw = event.data instanceof Blob ? await event.data.text() : event.data;
                    const response = JSON.parse(raw);

                    if (response.error) {
                        console.error('Gemini Live Error:', response.error);
                        this.stop();
                        return;
                    }

                    const parts = response?.serverContent?.modelTurn?.parts || [];
                    for (const part of parts) {
                        if (part.inlineData && part.inlineData.mimeType?.startsWith('audio/pcm')) {
                            this.lastAudioReceivedAt = Date.now();
                            this.isWaitingPageTurn = true;
                            await this.playPcmAudio(part.inlineData.data);
                        }
                    }
                };

                this.ws.onerror = (err) => {
                    console.error('WebSocket Error:', err);
                    this.stop();
                    resolve(false);
                };

                this.ws.onclose = () => {
                    this.isConnected = false;
                };
            });
        } catch (err) {
            console.error(err);
            alert(err.message);
            this.stop();
            return false;
        }
    }

    // Pantau antrean audio nyata: hanya pindah halaman jika seluruh suara selesai diputar & hening > 2.5 detik
    startPlaybackMonitor() {
        if (this.silenceCheckInterval) clearInterval(this.silenceCheckInterval);

        this.silenceCheckInterval = setInterval(() => {
            if (!this.isConnected || !this.audioCtx || !this.isWaitingPageTurn) return;

            const isAudioStillPlaying = this.activeSources.length > 0 || (this.nextStartTime > this.audioCtx.currentTime + 0.1);
            const silentDurationMs = Date.now() - this.lastAudioReceivedAt;

            // Pastikan tidak ada audio yang sedang diputar DAN tidak ada data baru selama 2.5 detik
            if (!isAudioStillPlaying && silentDurationMs > 2500) {
                this.isWaitingPageTurn = false;
                if (this.autoTurnPage && typeof this.onPageFinished === 'function') {
                    this.onPageFinished();
                }
            }
        }, 400);
    }

    getOptimizedJpegBase64(canvasElement) {
        const maxWidth = 1024;
        if (canvasElement.width <= maxWidth) {
            return canvasElement.toDataURL('image/jpeg', 0.75).split(',')[1];
        }
        const scale = maxWidth / canvasElement.width;
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = maxWidth;
        tempCanvas.height = Math.round(canvasElement.height * scale);

        const ctx = tempCanvas.getContext('2d');
        ctx.drawImage(canvasElement, 0, 0, tempCanvas.width, tempCanvas.height);
        return tempCanvas.toDataURL('image/jpeg', 0.75).split(',')[1];
    }

    stopCurrentAudioQueue() {
        this.isWaitingPageTurn = false;
        for (const src of this.activeSources) {
            try { src.stop(); } catch (e) {}
        }
        this.activeSources = [];
        if (this.audioCtx) {
            this.nextStartTime = this.audioCtx.currentTime;
        }
    }

    sendPageCanvas(canvasElement) {
        if (!this.isConnected || !this.ws || this.ws.readyState !== WebSocket.OPEN || !canvasElement) return;

        this.stopCurrentAudioQueue();

        const base64Jpeg = this.getOptimizedJpegBase64(canvasElement);
        const clientMsg = {
            clientContent: {
                turns: [{
                    role: 'user',
                    parts: [
                        { inlineData: { mimeType: 'image/jpeg', data: base64Jpeg } },
                        { text: 'Lafalkan seluruh teks Bahasa Indonesia pada gambar ini dari awal hingga akhir kalimat terakhir, lalu diam.' }
                    ]
                }],
                turnComplete: true
            }
        };
        this.ws.send(JSON.stringify(clientMsg));
    }

    async playPcmAudio(base64Pcm) {
        if (!this.audioCtx) return;

        if (this.audioCtx.state === 'suspended') {
            await this.audioCtx.resume();
        }

        const binary = atob(base64Pcm);
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);

        const int16 = new Int16Array(bytes.buffer);
        const float32 = new Float32Array(int16.length);
        for (let i = 0; i < int16.length; i++) float32[i] = int16[i] / 32768.0;

        const audioBuffer = this.audioCtx.createBuffer(1, float32.length, 24000);
        audioBuffer.getChannelData(0).set(float32);

        const source = this.audioCtx.createBufferSource();
        source.buffer = audioBuffer;
        source.connect(this.audioCtx.destination);

        const now = this.audioCtx.currentTime;
        const startTime = this.nextStartTime > now ? this.nextStartTime : now + 0.03;

        source.start(startTime);
        this.nextStartTime = startTime + audioBuffer.duration;

        this.activeSources.push(source);
        source.onended = () => {
            this.activeSources = this.activeSources.filter(s => s !== source);
        };
    }

    stop() {
        this.isConnected = false;
        this.stopCurrentAudioQueue();
        if (this.silenceCheckInterval) {
            clearInterval(this.silenceCheckInterval);
            this.silenceCheckInterval = null;
        }
        if (this.ws) {
            this.ws.close();
            this.ws = null;
        }
        if (this.audioCtx) {
            this.audioCtx.close().catch(() => {});
            this.audioCtx = null;
        }
    }
}

window.geminiLiveReader = new GeminiLiveBookReader();
