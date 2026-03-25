<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// 魚種一覧を取得
$fish_sql = "SELECT * FROM fish_species ORDER BY name ASC";
$fish_stmt = $pdo->prepare($fish_sql);
$fish_stmt->execute();
$fishes = $fish_stmt->fetchAll(PDO::FETCH_ASSOC);

// 検索条件を取得
$selected_fish_id = isset($_GET['fish_id']) ? trim($_GET['fish_id']) : '';
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$walk_time = isset($_GET['walk_time']) ? trim($_GET['walk_time']) : '';

// 船宿一覧を取得
$sql = "
SELECT 
    inns.*, 
    GROUP_CONCAT(DISTINCT fish_species.name ORDER BY fish_species.name SEPARATOR ' / ') AS fish_names
FROM inns
LEFT JOIN inn_fish_species 
    ON inns.id = inn_fish_species.inn_id
LEFT JOIN fish_species 
    ON inn_fish_species.fish_species_id = fish_species.id
WHERE 1=1
";

$params = [];

// 魚種で絞り込み
if ($selected_fish_id !== '') {
    $sql .= "
    AND EXISTS (
        SELECT 1
        FROM inn_fish_species ifs2
        WHERE ifs2.inn_id = inns.id
          AND ifs2.fish_species_id = :fish_id
    )
    ";
    $params[':fish_id'] = (int)$selected_fish_id;
}

// フリーワード検索
if ($keyword !== '') {
    $sql .= "
    AND (
        inns.name LIKE :keyword
        OR inns.area LIKE :keyword
        OR inns.nearest_station LIKE :keyword
        OR inns.description LIKE :keyword
    )
    ";
    $params[':keyword'] = '%' . $keyword . '%';
}

// 徒歩分数で絞り込み
if ($walk_time !== '') {
    $sql .= " AND inns.walk_minutes <= :walk_time ";
    $params[':walk_time'] = (int)$walk_time;
}

$sql .= "
GROUP BY inns.id
ORDER BY inns.walk_minutes ASC, inns.name ASC
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    if ($key === ':fish_id' || $key === ':walk_time') {
        $stmt->bindValue($key, $value, PDO::PARAM_INT);
    } else {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
}

$stmt->execute();
$inns = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 旬の魚種表示用（とりあえず先頭4件）
$season_fishes = array_slice($fishes, 0, 4);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>釣近 | 船宿一覧</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- ヘッダー -->
    <header class="site-header">
        <div class="header-inner">
            <div class="header-logo-wrap">
                <div class="header-icon">🐙</div>
                <div class="header-logo">つりちか</div>
            </div>

            <nav class="header-nav">
                <a href="mypage.php">マイページ</a>
                <a href="logout.php">ログアウト</a>
            </nav>
        </div>
    </header>

    <!-- ヒーロー -->
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-visual left">🐙</div>
            <div class="hero-visual right">🐟</div>

            <div class="hero-content">
                <p class="welcome-message">
                    ようこそ、<?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?> さん
                </p>

                <h1 class="hero-title">釣りをもっと身近に。</h1>

                <p class="hero-sub">
                    駅からすぐ行ける船宿を、かんたんに探せる。
                </p>

                <div class="hero-search">
                    <div class="search-header">
                        <p class="search-label">SEARCH</p>
                        <h2>船宿をさがす</h2>
                        <p class="search-desc">
                            魚種・キーワード・徒歩分数で、駅近の船宿を絞り込めます。
                        </p>
                    </div>

                    <form action="home.php" method="GET" class="search-form">
                        <div class="search-grid">
                            <div class="form-group keyword-group">
                                <label for="keyword">フリーワード</label>
                                <input
                                    type="text"
                                    name="keyword"
                                    id="keyword"
                                    placeholder="船宿名・駅名・エリアで検索"
                                    value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>"
                                >
                            </div>

                            <div class="form-group">
                                <label for="fish_id">魚種</label>
                                <select name="fish_id" id="fish_id">
                                    <option value="">すべて</option>
                                    <?php foreach ($fishes as $fish): ?>
                                        <option value="<?php echo $fish['id']; ?>" <?php if ($selected_fish_id == $fish['id']) echo 'selected'; ?>>
                                            <?php echo htmlspecialchars($fish['name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="walk_time">徒歩</label>
                                <select name="walk_time" id="walk_time">
                                    <option value="">指定なし</option>
                                    <option value="5" <?php if ($walk_time === '5') echo 'selected'; ?>>5分以内</option>
                                    <option value="10" <?php if ($walk_time === '10') echo 'selected'; ?>>10分以内</option>
                                    <option value="15" <?php if ($walk_time === '15') echo 'selected'; ?>>15分以内</option>
                                    <option value="20" <?php if ($walk_time === '20') echo 'selected'; ?>>20分以内</option>
                                </select>
                            </div>
                        </div>

                        <div class="search-actions">
                            <button type="submit" class="search-btn">検索する</button>
                            <a href="home.php" class="reset-btn">条件をクリア</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 旬の魚種 -->
    <section class="fish-section">
        <div class="section-head">
            <h2>旬の魚種</h2>
            <p>気になる魚から、近くの船宿を探せます。</p>
        </div>

        <div class="fish-grid">
            <?php foreach ($season_fishes as $fish): ?>
                <a class="fish-card" href="home.php?fish_id=<?php echo $fish['id']; ?>">
                    <span class="fish-name"><?php echo htmlspecialchars($fish['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 検索結果件数 -->
    <section class="result-section">
        <p class="result-count">
            <?php echo count($inns); ?>件の船宿が見つかりました
        </p>
    </section>

    <!-- 一覧 -->
    <section class="inn-list-section">
        <?php if (count($inns) > 0): ?>
            <div class="inn-grid">
                <?php foreach ($inns as $inn): ?>
                    <article class="card">
                        <h3><?php echo htmlspecialchars($inn['name'], ENT_QUOTES, 'UTF-8'); ?></h3>

                        <p class="meta">
                            <?php echo htmlspecialchars($inn['area'], ENT_QUOTES, 'UTF-8'); ?>
                            <span class="meta-divider">/</span>
                            <?php echo htmlspecialchars($inn['nearest_station'], ENT_QUOTES, 'UTF-8'); ?>駅 徒歩
                            <?php echo htmlspecialchars($inn['walk_minutes'], ENT_QUOTES, 'UTF-8'); ?>分
                        </p>

                        <p class="fish-meta">
                            <strong>魚種：</strong>
                            <?php echo htmlspecialchars($inn['fish_names'] ?? '未登録', ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p class="description">
                            <?php echo htmlspecialchars($inn['description'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p class="detail-link-wrap">
                            <a class="detail-link" href="detail.php?id=<?php echo $inn['id']; ?>">詳細を見る</a>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card empty-card">
                <p>条件に合う船宿が見つかりませんでした。</p>
            </div>
        <?php endif; ?>
    </section>

</div>

</body>
</html>