<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Http\Exception\ForbiddenException;

class ProjectsController extends AppController
{
    /**
     * List of public projects, visible to every logged-in user.
     */
    public function index()
    {
        // The administrator works with the full list instead of the public one.
        if ($this->Authentication->getIdentity()->get('role') === 'admin') {
            return $this->redirect(['action' => 'all']);
        }

        $projects = $this->Projects->find()
            ->contain(['Users' => fn ($q) => $q->select(['id', 'first_name', 'last_name'])])
            ->where(['Projects.is_public' => true])
            ->orderBy(['Projects.created' => 'DESC'])
            ->all();

        $this->set(compact('projects'));
    }

    /**
     * A student submits a new project.
     */
    public function add()
    {
        $project = $this->Projects->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            // The author always comes from the session, never from the form.
            $data['user_id'] = $this->Authentication->getIdentity()->getIdentifier();

            $project = $this->Projects->patchEntity($project, $data, [
                'accessibleFields' => ['user_id' => true],
            ]);

            if ($this->Projects->save($project)) {
                $this->Flash->success(__('Your project has been submitted.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The project could not be saved. Please, try again.'));
        }

        $this->set(compact('project'));
    }

    /**
     * List of all projects, only for the administrator.
     */
    public function all()
    {
        if ($this->Authentication->getIdentity()->get('role') !== 'admin') {
            throw new ForbiddenException(__('Only the administrator can see all projects.'));
        }

        $projects = $this->Projects->find()
            ->contain(['Users' => fn ($q) => $q->select(['id', 'first_name', 'last_name'])])
            ->orderBy(['Projects.created' => 'DESC'])
            ->all();

        $this->set(compact('projects'));
    }
}