<?php
/**
 * Knowledge Base API Endpoints
 */

function getKBArticles($params) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM kb_articles WHERE status = 'published' ORDER BY updated_at DESC");
    $stmt->execute();
    $articles = $stmt->fetchAll();
    
    // Transform for frontend
    $transformed = array_map(function($article) {
        return [
            'id' => $article['id'],
            'title' => $article['title'],
            'content' => $article['content'],
            'excerpt' => substr($article['content'], 0, 150) . '...',
            'category' => [
                'name' => $article['category'],
                'slug' => strtolower(str_replace(' ', '_', $article['category']))
            ],
            'tags' => json_decode($article['tags'] ?? '[]'),
            'view_count' => (int)$article['views'],
            'helpful_count' => (int)$article['helpful_count'],
            'read_time' => ceil(str_word_count($article['content']) / 200),
            'updated_at' => $article['updated_at'],
            'created_at' => $article['created_at'],
            'status' => $article['status']
        ];
    }, $articles);
    
    jsonResponse(['success' => true, 'articles' => $transformed]);
}

function getKBArticle($id) {
    $db = getDB();
    
    // Increment view count
    $stmt = $db->prepare("UPDATE kb_articles SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
    
    $stmt = $db->prepare("SELECT * FROM kb_articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    
    if (!$article) {
        jsonResponse(['success' => false, 'error' => 'Article not found'], 404);
    }
    
    $transformed = [
        'id' => $article['id'],
        'title' => $article['title'],
        'content' => $article['content'],
        'category' => [
            'name' => $article['category'],
            'slug' => strtolower(str_replace(' ', '_', $article['category']))
        ],
        'tags' => json_decode($article['tags'] ?? '[]'),
        'view_count' => (int)$article['views'],
        'helpful_count' => (int)$article['helpful_count'],
        'read_time' => ceil(str_word_count($article['content']) / 200),
        'updated_at' => $article['updated_at'],
        'created_at' => $article['created_at']
    ];
    
    jsonResponse(['success' => true, 'article' => $transformed]);
}

function createKBArticle($body) {
    $db = getDB();
    
    $title = $body['title'] ?? '';
    $content = $body['content'] ?? '';
    $category = $body['category'] ?? '';
    $tags = json_encode($body['tags'] ?? []);
    
    if (!$title || !$content || !$category) {
        jsonResponse(['success' => false, 'error' => 'Missing required fields: title, content, category'], 400);
    }
    
    $stmt = $db->prepare("
        INSERT INTO kb_articles (title, content, category, tags, author_id, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, 1, 'published', NOW(), NOW())
    ");
    $stmt->execute([$title, $content, $category, $tags]);
    
    $articleId = $db->lastInsertId();
    
    $stmt = $db->prepare("SELECT * FROM kb_articles WHERE id = ?");
    $stmt->execute([$articleId]);
    $article = $stmt->fetch();
    $article['tags'] = json_decode($article['tags'] ?? '[]');
    
    jsonResponse(['success' => true, 'article' => $article, 'message' => 'Article created successfully']);
}

function searchKBArticles($body) {
    $db = getDB();
    $query = $body['query'] ?? '';
    
    if (!$query) {
        jsonResponse(['success' => false, 'error' => 'Search query required'], 400);
    }
    
    $searchTerm = '%' . $query . '%';
    $stmt = $db->prepare("
        SELECT * FROM kb_articles 
        WHERE status = 'published' 
        AND (title LIKE ? OR content LIKE ? OR tags LIKE ?)
        ORDER BY views DESC
    ");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $articles = $stmt->fetchAll();
    
    // Transform for frontend
    $transformed = array_map(function($article) {
        return [
            'id' => $article['id'],
            'title' => $article['title'],
            'content' => $article['content'],
            'excerpt' => substr($article['content'], 0, 150) . '...',
            'category' => [
                'name' => $article['category'],
                'slug' => strtolower(str_replace(' ', '_', $article['category']))
            ],
            'tags' => json_decode($article['tags'] ?? '[]'),
            'view_count' => (int)$article['views'],
            'helpful_count' => (int)$article['helpful_count'],
            'read_time' => ceil(str_word_count($article['content']) / 200),
            'updated_at' => $article['updated_at']
        ];
    }, $articles);
    
    jsonResponse(['success' => true, 'articles' => $transformed]);
}
