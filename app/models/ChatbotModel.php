<?php class ChatbotModel extends Model {

    public function search(string $query): array {
        return $this->callSP('sp_chatbot_search_faq', [$query]);
    }

    public function logMessage(string $sessionId, string $visitorName, string $message,
                               string $response, ?int $faqId, bool $resolved, string $ip): ?array {
        return $this->callSPRow('sp_chatbot_log_message',
            [$sessionId, $visitorName, $message, $response, $faqId, (int)$resolved, $ip]);
    }

    public function saveSuggestion(string $question, string $sessionId): void {
        $this->callSPExec('sp_chatbot_save_suggestion', [$question, $sessionId]);
    }

    public function incrementHits(int $faqId): void {
        $this->callSPExec('sp_chatbot_increment_hits', [$faqId]);
    }

    public function getAllFaqs(int $status = 1): array {
        return $this->callSP('sp_chatbot_get_faqs', [$status === -1 ? -1 : $status]);
    }

    public function saveFaq(int $id, string $question, string $answer,
                            string $category, string $keywords, int $status, int $createdBy): ?array {
        return $this->callSPRow('sp_chatbot_save_faq',
            [$id, $question, $answer, $category, $keywords, $status, $createdBy]);
    }

    public function deleteFaq(int $id): void {
        $this->callSPExec('sp_chatbot_delete_faq', [$id]);
    }

    public function getSuggestions(string $status = 'pending'): array {
        return $this->callSP('sp_chatbot_get_suggestions', [$status]);
    }

    public function promoteSuggestion(int $suggestionId, string $answer,
                                      string $category, string $keywords, int $reviewedBy): ?array {
        return $this->callSPRow('sp_chatbot_promote_suggestion',
            [$suggestionId, $answer, $category, $keywords, $reviewedBy]);
    }

    public function dismissSuggestion(int $id, int $reviewedBy): void {
        $this->callSPExec('sp_chatbot_dismiss_suggestion', [$id, $reviewedBy]);
    }
}
