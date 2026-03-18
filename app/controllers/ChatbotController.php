<?php
class ChatbotController extends Controller {
    private ChatbotModel $chatbot;

    public function __construct() {
        parent::__construct();
        require_once base_app . 'app/models/ChatbotModel.php';
        $this->chatbot = new ChatbotModel();
    }

    /**
     * Public AJAX: visitor sends a message
     * POST ?action=chatbot_ask
     */
    public function ask(): void {
        if (!$this->isPost()) { $this->json(['status'=>'error','msg'=>'Bad request']); }
        $this->validateCsrf();

        $message   = Security::cleanPost('message');
        $visitorName = Security::cleanPost('name');
        $sessionId = session_id();
        $ip        = Security::getIP();
        $response  = '';
        $faqId     = null;
        $resolved  = false;

        if (empty($message)) {
            $this->json(['status'=>'error','msg'=>'Please type a message.']);
            return;
        }

        // Search knowledge base
        $results = $this->chatbot->search($message);

        if (!empty($results)) {
            $best  = $results[0];
            $faqId = (int)$best['id'];
            $response = $best['answer'];
            $resolved = true;
            $this->chatbot->incrementHits($faqId);
        } else {
            // No match — save as a suggestion for admins
            $this->chatbot->saveSuggestion($message, $sessionId);
            $response = "Thank you for your question! Our team has been notified and will add an answer shortly. For urgent matters, call +(256) 708 882 921 or email info@budducbspewosacco.com.";
        }

        // Log the conversation
        $this->chatbot->logMessage($sessionId, $visitorName, $message, $response, $faqId, $resolved, $ip);

        $this->json([
            'status'   => 'success',
            'response' => $response,
            'resolved' => $resolved,
        ]);
    }

    // ---- Admin endpoints ----

    public function adminFaqs(): void {
        $this->requireAdmin();
        $faqs = $this->chatbot->getAllFaqs(-1);
        $this->render('layouts/admin', [
            'pageTitle' => 'Chatbot FAQ Knowledge Base',
            'bodyView'  => 'admin/chatbot/faqs',
            'faqs'      => $faqs,
        ]);
    }

    public function adminSuggestions(): void {
        $this->requireAdmin();
        $suggestions = $this->chatbot->getSuggestions('');
        $this->render('layouts/admin', [
            'pageTitle'   => 'Visitor Questions',
            'bodyView'    => 'admin/chatbot/suggestions',
            'suggestions' => $suggestions,
        ]);
    }

    public function saveFaq(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $result = $this->chatbot->saveFaq(
            Security::cleanInt($_POST['id'] ?? 0),
            Security::cleanPost('question'),
            Security::cleanPost('answer'),
            Security::cleanPost('category'),
            Security::cleanPost('keywords'),
            Security::cleanInt($_POST['status'] ?? 1),
            (int)$user['id']
        );
        $this->json(['status' => $result ? 'success' : 'error']);
    }

    public function deleteFaq(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $this->chatbot->deleteFaq(Security::cleanInt($_POST['id'] ?? 0));
        $this->json(['status' => 'success']);
    }

    public function promoteSuggestion(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $result = $this->chatbot->promoteSuggestion(
            Security::cleanInt($_POST['id'] ?? 0),
            Security::cleanPost('answer'),
            Security::cleanPost('category'),
            Security::cleanPost('keywords'),
            (int)$user['id']
        );
        $this->json(['status' => $result ? 'success' : 'error']);
    }

    public function dismissSuggestion(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $this->chatbot->dismissSuggestion(
            Security::cleanInt($_POST['id'] ?? 0),
            (int)$user['id']
        );
        $this->json(['status' => 'success']);
    }
}
