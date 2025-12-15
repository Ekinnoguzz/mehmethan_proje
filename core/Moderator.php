<?php
/**
 * Content Moderation System
 * Yasaklı kelime kontrolü ve otomatik moderasyon
 */

class Moderator {
    private $bannedWords = [
        // Küfür ve hakaret kelimeleri (sansürlü hali)
        'amk', 'aq', 'amq', 'mk', 'mq',
        'salak', 'aptal', 'gerizekalı', 'mal', 'ahmak',
        'it', 'köpek', 'domuz', 'eşek',
        'orospu', 'oruspu', 'piç', 'pic',
        'serefsiz', 'şerefsiz', 'alçak',
        'göt', 'got', 'sik', 'yarrak',
        // Spam kelimeleri
        'viagra', 'casino', 'porn', 'sex',
        // Tehdit içerikli
        'öldür', 'oldur', 'vur', 'döv', 'dov'
    ];
    
    /**
     * İçeriği kontrol et - Yasaklı kelime var mı?
     * @return bool true = temiz, false = şüpheli
     */
    public function isClean($content) {
        $content = mb_strtolower($content, 'UTF-8');
        
        // Boşluk ve özel karakterleri temizle
        $cleanContent = preg_replace('/[^a-züğışöç0-9\s]/ui', '', $content);
        
        foreach ($this->bannedWords as $word) {
            // Tam kelime eşleşmesi kontrol et
            if (preg_match('/\b' . preg_quote($word, '/') . '\b/u', $cleanContent)) {
                return false;
            }
            
            // Karakterler arası boşluk/özel karakter ile atlatma kontrolü
            // Örnek: a m k, a.m.k, a-m-k
            $spacedWord = implode('[^a-züğışöç0-9]*', str_split($word));
            if (preg_match('/' . $spacedWord . '/ui', $content)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Otomatik moderasyon kararı ver
     * @return string 'approved' veya 'pending'
     */
    public function moderateContent($content) {
        // İçerik boşsa otomatik reddet
        if (empty(trim($content))) {
            return 'rejected';
        }
        
        // Yasaklı kelime kontrolü
        if (!$this->isClean($content)) {
            return 'pending'; // Admin onayına gönder
        }
        
        // Çok kısa yorumlar şüpheli (spam olabilir)
        if (mb_strlen(trim($content), 'UTF-8') < 10) {
            return 'pending';
        }
        
        // Her şey temizse direkt onayla
        return 'approved';
    }
    
    /**
     * Moderasyon mesajı oluştur
     */
    public function getModerationMessage($status) {
        switch ($status) {
            case 'approved':
                return 'Yorumunuz başarıyla yayınlandı!';
            case 'pending':
                return 'Yorumunuz incelemeye alındı. Onaylandıktan sonra yayınlanacak.';
            case 'rejected':
                return 'Yorumunuz uygunsuz içerik tespit edildiği için reddedildi.';
            default:
                return 'Bir hata oluştu.';
        }
    }
    
    /**
     * Yasaklı kelimeleri getir (admin paneli için)
     */
    public function getBannedWords() {
        return $this->bannedWords;
    }
    
    /**
     * Yeni yasaklı kelime ekle
     */
    public function addBannedWord($word) {
        $word = mb_strtolower(trim($word), 'UTF-8');
        if (!in_array($word, $this->bannedWords)) {
            $this->bannedWords[] = $word;
            return true;
        }
        return false;
    }
    
    /**
     * Spam/Brigading kontrolü - 1 saat içinde çok fazla yorum var mı?
     * @param PDO $pdo Database connection
     * @param int $universityId Üniversite ID
     * @param int $threshold Eşik değeri (varsayılan 10)
     * @return array ['isSuspicious' => bool, 'count' => int, 'flagged' => int]
     */
    public function checkSpamActivity($pdo, $universityId, $threshold = 10) {
        // Son 1 saatte bu üniversiteye kaç yorum yapılmış?
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reviews 
            WHERE university_id = ? 
            AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ");
        $stmt->execute([$universityId]);
        $result = $stmt->fetch();
        $count = $result['count'];
        
        $isSuspicious = ($count >= $threshold);
        $flaggedCount = 0;
        
        // Eğer şüpheli aktivite varsa, son 1 saatteki tüm yorumları pending'e çek
        if ($isSuspicious) {
            $updateStmt = $pdo->prepare("
                UPDATE reviews 
                SET status = 'pending'
                WHERE university_id = ? 
                AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
                AND status = 'approved'
            ");
            $updateStmt->execute([$universityId]);
            $flaggedCount = $updateStmt->rowCount();
        }
        
        return [
            'isSuspicious' => $isSuspicious,
            'count' => $count,
            'flagged' => $flaggedCount
        ];
    }
}
