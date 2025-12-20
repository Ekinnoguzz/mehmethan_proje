<?php
/**
 * Content Moderation System
 * Yasaklı kelime kontrolü ve otomatik moderasyon
 */

class Moderator {
    private $bannedWords = [
        // Küfür ve hakaret kelimeleri (sansürlü hali)
        'amk', 'aq', 'amq', 'mk', 'mq', 'amına', 'amina', 'amcık', 'amcik', 'amck',
        'salak', 'aptal', 'gerizekalı', 'gerizekalı', 'mal', 'ahmak', 'dangalak', 'geri zekalı',
        'it', 'köpek', 'domuz', 'eşek', 'hayvan', 'beyin yoksunu', 'kancık', 'kancik',
        'orospu', 'oruspu', 'piç', 'pic', 'pezevenk', 'kahpe', 'sürtük', 'surtuk',
        'serefsiz', 'şerefsiz', 'alçak', 'aşağılık', 'asagilik', 'namussuz', 'haysiyetsiz',
        'göt', 'got', 'sik', 'yarrak', 'siktir', 'siktr', 'amcuk', 'taşak', 'tasak',
        'bok', 'kaka', 'pislik', 'çöp', 'cop',
        // Dini/ırkçı hakaret
        'kafir', 'gavur', 'zenci', 'çingene', 'cingene',
        // Spam kelimeleri
        'viagra', 'casino', 'porn', 'sex', 'seks', 'porno', 'kumar', 'bahis',
        'şans oyunu', 'sans oyunu', 'bedava', 'click here', 'tıkla', 'tikla',
        // Tehdit içerikli
        'öldür', 'oldur', 'vur', 'döv', 'dov', 'geberteyim', 'gebersin',
        'tecavüz', 'tecavuz', 'taciz', 'öldüreceğim', 'oldurecegim',
        'kelleni', 'seni bitireceğim', 'seni bitirecegim', 'hakkından geleceğim',
        'intikam', 'hesap soracağım', 'hesap soracagim',
        // Aşağılayıcı
        'zavallı', 'zavalli', 'acınası', 'acinasi', 'ezik', 'loser',
        'beceriksiz', 'işe yaramaz', 'ise yaramaz', 'değersiz', 'degersiz'
    ];
    
    /**
     * İçeriği kontrol et - Yasaklı kelime var mı?
     * @return bool true = temiz, false = şüpheli
     */
    public function isClean($content) {
        $content = mb_strtolower($content, 'UTF-8');
        
        // Boşluk ve özel karakterleri temizle
        $cleanContent = preg_replace('/[^a-z0-9\s]/ui', '', $content);
        
        foreach ($this->bannedWords as $word) {
            $word = mb_strtolower($word, 'UTF-8');
            
            // Tam kelime eşleşmesi kontrol et - simple strpos kullan
            if (strpos($cleanContent, $word) !== false) {
                return false;
            }
            
            // Karakterler arası boşluk/özel karakter ile atlatma kontrolü
            // Örnek: a m k, a.m.k, a-m-k - basitleştirilmiş kontrol
            $spacedPattern = str_replace(' ', '', $word);
            $contentNoSpaces = str_replace([' ', '.', '-', '_'], '', $content);
            
            if (strpos($contentNoSpaces, $spacedPattern) !== false) {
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
