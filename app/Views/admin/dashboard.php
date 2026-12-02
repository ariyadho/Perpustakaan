<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="tab-content" id="adminTabContent">
    <?= $this->include('admin/partials/tabs/overview') ?>
    <?= $this->include('admin/partials/tabs/add_book') ?>
    <?= $this->include('admin/partials/tabs/books') ?>
    <?= $this->include('admin/partials/tabs/categories') ?>
    <?= $this->include('admin/partials/tabs/users') ?>
    <?= $this->include('admin/partials/tabs/logs') ?>
    <?= $this->include('admin/partials/tabs/maintenance') ?>
</div>
<?= $this->endSection() ?>