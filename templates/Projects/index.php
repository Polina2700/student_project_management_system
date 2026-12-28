<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Project> $projects
 */
?>
<div class="projects index content">
    <?php $identity = $this->request->getAttribute('identity'); ?>
    <p>Hello, <?= h($identity->get('first_name') . ' ' . $identity->get('last_name')) ?></p>
    <?= $this->Html->link(__('Submit a project'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Public projects') ?></h3>

    <?php foreach ($projects as $project) : ?>
        <div class="project">
            <h4><?= h($project->title) ?></h4>
            <p><?= h($project->description) ?></p>
            <p>
                <?= $this->Html->link('GitHub', $project->github_url) ?>
                <?php if ($project->report_url) : ?>
                    | <?= $this->Html->link('Report', $project->report_url) ?>
                <?php endif; ?>
            </p>
            <small>by <?= h($project->user->first_name . ' ' . $project->user->last_name) ?></small>
            <hr>
        </div>
    <?php endforeach; ?>
</div>