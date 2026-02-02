<?php
namespace App\Controllers;

use App\Core\Controller;

class Projects extends Controller {
    public function __construct() {
        $this->projectModel = $this->model('Project');
        $this->taskModel = $this->model('Task');
        $this->userModel = $this->model('User');
    }

    public function index() {
        $projects = $this->projectModel->getProjects($_SESSION['tenant_id']);
        $data = [
            'title' => 'Projeler',
            'projects' => $projects
        ];
        $this->view('projects/index', $data);
    }

    public function tasks() {
        $tasks = $this->taskModel->getTasks($_SESSION['tenant_id']);
        $data = [
            'title' => 'Görevler',
            'tasks' => $tasks
        ];
        $this->view('projects/tasks', $data);
    }

    public function add_task() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);
            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'project_id' => $_POST['project_id'],
                'assigned_to' => $_POST['assigned_to'],
                'title' => trim($_POST['title']),
                'description' => trim($_POST['description']),
                'priority' => $_POST['priority'],
                'status' => 'todo',
                'due_date' => $_POST['due_date']
            ];

            if ($this->taskModel->addTask($data)) {
                header('location: ' . URLROOT . '/projects/tasks');
            }
        } else {
            $projects = $this->projectModel->getProjects($_SESSION['tenant_id']);
            // Note: In a real system, we would filter users by tenant_id too
            $data = [
                'title' => 'Yeni Görev',
                'projects' => $projects
            ];
            $this->view('projects/add_task', $data);
        }
    }
}
