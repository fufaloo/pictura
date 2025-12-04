<?php

namespace App\Services;

use App\Kernel\Database\DatabaseInterface;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;

class ReportsService
{
    public function __construct(
        private DatabaseInterface $database,
    )
    {
    }

    public function get($postId, $userId)
    {
        $sql = "SELECT r.*, p.*, u.*, a.id_user as id_admin, a.name_user as name_admin, a.avatar_type as avatar_type_admin FROM reports r LEFT JOIN posts p ON r.id_post=p.id_post LEFT JOIN users u ON r.id_user=u.id_user LEFT JOIN users a ON r.reviewed_by_report=a.id_user
                     WHERE r.id_post = ".$postId." AND r.id_user = ".$userId;
        $reports = $this->database->query($sql);

        if (empty($reports)) {
            return null;
        }
        $report = $reports[0];
        $result = new Report(
            new Post(
                $report['id_post'],
                $report['name_post'],
                $report['description_post'],
                $report['date_post'],
                $report['image_type'],
            ),
            new User(
                $report['id_user'],
                $report['name_user'],
                ($report['avatar_type']==null) ? '' : $report['avatar_type'],
            ),
            $report['type_report'],
            $report['description_report'],
            $report['status_report'],
            $report['created_at_report'],
        );

        if ($report['id_admin']!=null){
            $result->setReviewedBy(
                new User(
                    $report['id_admin'],
                    $report['name_admin'],
                    ($report['avatar_type_admin']==null) ? '' : $report['avatar_type_admin'],
                )
            );
            $result->setActionTaken($report['action_taken_report']);
        }
        return $result;
    }

    public function allByStatus($status): array
    {
        $sql = "SELECT 
                p.*,
                u.*,
                COUNT(r.id_post) as count_report,
                (
                    SELECT r2.type_report
                    FROM reports r2 
                    WHERE r2.id_post = p.id_post 
                    AND r2.status_report = '$status'
                    GROUP BY r2.type_report 
                    ORDER BY COUNT(*) DESC 
                    LIMIT 1
                ) as complaint_report,
                MAX(r.action_taken_report) as action_taken_report,
                MAX(r.status_report) as status_report
            FROM reports r 
            LEFT JOIN posts p ON r.id_post = p.id_post 
            LEFT JOIN users_posts up ON r.id_post = up.id_post 
            LEFT JOIN users u ON up.id_user = u.id_user 
            WHERE r.status_report = '$status'
            GROUP BY p.id_post, u.id_user
            ORDER BY count_report DESC;";

        $posts = $this->database->query($sql);

        if (empty($posts)) {
            return [];
        }

        return $posts;
    }

    public function deletePost($idPost, $idAdmin)
    {
        return $this->database->deletePostFromReports($idPost, $idAdmin);
    }

    public function rejectReports($idPost, $idAdmin)
    {
        return $this->database->update('reports',[
            'reviewed_by_report' => $idAdmin,
            'action_taken_report' => 'no_action',
            'status_report' => 'rejected',
        ], [
            'id_post' => $idPost,
            'status_report' => 'pending',
        ]);
    }

    public function insert($postId, $userId, $type, $description)
    {
        return $this->database->insert('reports', [
            'id_post' => $postId,
            'id_user' => $userId,
            'type_report' => $type,
            'status_report' => 'pending',
            'description_report' => $description
        ], hasAutoIncrement: false);

    }

}