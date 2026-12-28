<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Project $project
 */
?>
<div class="projects form content">
    <?= $this->Form->create($project) ?>
    <fieldset>
        <legend><?= __('Submit a project') ?></legend>
        <?php
            echo $this->Form->control('title');
            echo $this->Form->control('description');
            echo $this->Form->control('github_url', ['label' => 'GitHub link']);
            echo $this->Form->control('report_url', ['label' => 'Overleaf report link (optional)']);
            echo $this->Form->control('is_public', ['label' => 'I allow my project to be shown to other students']);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>