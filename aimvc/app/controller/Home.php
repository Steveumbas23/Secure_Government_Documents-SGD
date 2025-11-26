<?php
class Home extends Controller
{
    private $documentModel;
    private $currentUser;

    public function __construct() {
        require_once dirname(__DIR__) . '/model/DocumentModel.php';
        $this->documentModel = new DocumentModel();
        $this->currentUser = $_SESSION['user'] ?? null;
        if (!$this->currentUser) {
            header('Location: ' . APP_PATH . '/Auth/signin');
            exit;
        }
    }

    public function index() {
        $stats = $this->documentModel->getStats();
        $recentDocuments = $this->documentModel->getRecentDocuments(6);

        $arr_data = [
            'title' => "Dashboard",
            'stats' => $stats,
            'recent_documents' => $recentDocuments
        ];

        $this->display("template/header", $arr_data);
        $this->display("home/index", $arr_data);
        $this->display("template/footer");
    }

    public function page($current_page=2, $next_page=3, $prev_page=1) {
        $arr_data['current'] = $current_page;
        $arr_data['next'] = $next_page;
        $arr_data['previous'] = $prev_page;
        $arr_data['title'] = "Personal Page";

        $this->display("template/header", $arr_data);
        $this->display("home/page", $arr_data);
        $this->display("template/footer");
    }

    //Get status
    private function _status() {
        echo "This is home/status.";
    }
}
?>
