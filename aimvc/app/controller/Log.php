<?php
class Log extends Controller
{
    private $documentModel;
    private $userModel;

    public function __construct() {
        require_once dirname(__DIR__) . '/model/DocumentModel.php';
        $this->documentModel = new DocumentModel();
        require_once dirname(__DIR__) . '/model/UserModel.php';
        $this->userModel = new UserModel();
    }

    public function index() {
        $logs = $this->documentModel->getUploadLog(null, null, null, 200);
        $role = strtolower($_SESSION['user']['role'] ?? '');
        if ($role === 'staff') {
            $logs = array_filter($logs, function ($log) {
                return ($log['visibility'] ?? 'public') !== 'private';
            });
        }
        $users = $this->userModel->getAllUsers();

        $arr_data = [
            'title' => "Log",
            'logs' => $logs,
            'users' => $users
        ];

        $this->display("template/header", $arr_data);
        $this->display("log/index", $arr_data);
        $this->display("template/footer");
    }
}
?>


