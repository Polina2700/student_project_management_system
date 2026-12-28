<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Project> $projects
 */
?>
<div class="projects index content">
    <h3><?= __('All projects') ?></h3>
    <table>
        <thead>
            <tr>
                <th><?= __('Title') ?></th>
                <th><?= __('Author') ?></th>
                <th><?= __('Description') ?></th>
                <th><?= __('Links') ?></th>
                <th><?= __('Public') ?></th>
                <th><?= __('Submitted') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $project) : ?>
            <tr>
                <td><?= h($project->title) ?></td>
                <td><?= h($project->user->first_name . ' ' . $project->user->last_name) ?></td>
                <td><?= h($project->description) ?></td>
                <td>
                    <?= $this->Html->link('GitHub', $project->github_url) ?>
                    <?php if ($project->report_url) : ?>
                        <br><?= $this->Html->link('Report', $project->report_url) ?>
                    <?php endif; ?>
                </td>
                <td><?= $project->is_public ? __('yes') : __('no') ?></td>
                <td><?= h($project->created->format('d.m.Y')) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>