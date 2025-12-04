<?php

namespace App\Controllers\Admin;

use App\Kernel\Controller\Controller;
use App\Services\ReportsService;

class ReportsController extends Controller
{

    public function index(): void
    {
        $this->view('admin/reports');
    }

    public function display(): void
    {
        $status = $this->getRequest()->getInput('status');
        $reportsService = new ReportsService($this->getDatabase());
        $reports = $reportsService->allByStatus($status);
        if (empty($reports)) {
            echo json_encode([
                'success' => false,
                'message' => 'Жалоб с таким статусом не найдено'
            ]);
            exit;
        }
        $reports = array_map(function ($report) {
            return [
                'id_post' => $report['id_post'],
                'name_post' => $report['name_post'],
                'description_post' => $report['description_post'],
                'image_post' => $this->getStorage()->url("posts/".$report['id_post']."/original.".$report['image_type']),
                'id_author' => $report['id_user'],
                'name_author' => $report['name_user'],
                'avatar_author' => $this->getStorage()->url("users/".$report['id_user']."/original.".($report['avatar_type']==null) ? '' : $report['avatar_type']),
                'count_report' => $report['count_report'],
                'complaint' => $report['complaint_report'],
                'action_taken' => $report['action_taken_report'],
                'status_report' => $report['status_report'],
            ];
        }, $reports);

        echo json_encode([
            'success' => true,
            'reports' => $reports
        ]);
        exit;
    }

    public function executeAction()
    {
        $action = $this->getRequest()->getInput('action');
        $idPost = $this->getRequest()->getInput('id_post');
        $idAdmin = $this->getAuth()->getUser()->getId();
        $reportsService = new ReportsService($this->getDatabase());
        if ($action == 'delete') {
            if ($reportsService->deletePost($idPost, $idAdmin)) {
                echo json_encode([
                    'success' => true
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Не удалось удалить пост'
                ]);
            }
        } else if ($action == 'reject') {
            if ($reportsService->rejectReports($idPost, $idAdmin)) {
                echo json_encode([
                    'success' => true
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Не удалось удалить пост'
                ]);
            }
        }
        exit;
    }
}