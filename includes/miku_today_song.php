<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
/* miku: 侧边栏「今日の一曲」。从已发布文章里写过的 [song] 歌曲卡片中每天挑一首，点了去那篇文章。
 * 一首都没有时不显示。后台开关「今日の一曲」（mikuTodaySong）。样式在 css/miku-widgets.css。 */
if ($this->options->mikuTodaySong !== 'off' && function_exists('Miku_Song_Attrs')) :
    $mikuDb = Typecho_Db::get();
    /* 候选歌曲列表缓存在 usr/cache/miku-card/：只有文章增删改、定时文章上线时（最新修改时间或篇数变了）才重新扫正文，
     * 免得每个页面都把所有文章全文读一遍 */
    $mikuStamp = $mikuDb->fetchRow($mikuDb->select(array('MAX(modified)' => 'm', 'COUNT(cid)' => 'n'))->from('table.contents')
        ->where('type = ?', 'post')->where('status = ?', 'publish')->where('created <= ?', time()));
    $mikuKey = md5(($mikuStamp ? $mikuStamp['m'] . '|' . $mikuStamp['n'] : '') . '|1');
    $mikuCacheFile = rtrim(__TYPECHO_ROOT_DIR__, '/\\') . '/usr/cache/miku-card/today-song.json';
    $mikuCached = is_file($mikuCacheFile) ? json_decode((string) @file_get_contents($mikuCacheFile), true) : null;
    if (is_array($mikuCached) && isset($mikuCached['key'], $mikuCached['songs']) && $mikuCached['key'] === $mikuKey) {
        $mikuSongs = $mikuCached['songs'];
    } else {
        $mikuRows = $mikuDb->fetchAll($mikuDb->select('cid', 'title', 'slug', 'created', 'type', 'text')
            ->from('table.contents')
            ->where('type = ?', 'post')
            ->where('status = ?', 'publish')
            ->where('created <= ?', time())
            ->where('password IS NULL OR password = ?', '')
            ->where('text LIKE ?', '%[song %')
            ->order('created', Typecho_Db::SORT_DESC)
            ->limit(200));
        $mikuSongs = array();
        foreach ($mikuRows as $mikuRow) {
            if (!preg_match_all('/\[song\s+([^\]]*)\]/iu', $mikuRow['text'], $mikuM)) continue;
            foreach ($mikuM[1] as $mikuRaw) {
                $mikuA = Miku_Song_Attrs($mikuRaw);
                if (!empty($mikuA['title'])) { $mikuR = $mikuRow; unset($mikuR['text']); $mikuSongs[] = array($mikuA, $mikuR); }
            }
        }
        $mikuDir = dirname($mikuCacheFile);
        if ((is_dir($mikuDir) || @mkdir($mikuDir, 0755, true)) && is_writable($mikuDir)) {
            @file_put_contents($mikuCacheFile, json_encode(array('key' => $mikuKey, 'songs' => $mikuSongs), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), LOCK_EX);
        }
    }
    if ($mikuSongs) :
        // 同一天所有访客看到同一首，第二天换
        list($mikuA, $mikuRow) = $mikuSongs[abs(crc32(date('Ymd') . '|miku')) % count($mikuSongs)];
        $mikuE = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
        $mikuVocal = isset($mikuA['vocal']) ? $mikuA['vocal'] : '';
        $mikuBy = array();
        if (!empty($mikuA['producer'])) $mikuBy[] = $mikuE($mikuA['producer']);
        if ($mikuVocal !== '') $mikuBy[] = 'feat. ' . $mikuE($mikuVocal);
        $mikuUrl = isset($mikuA['url']) && preg_match('#^https?://#i', $mikuA['url']) ? $mikuA['url'] : '';
        unset($mikuRow['text']); ?>
    <div class="card-widget miku-today-song" data-vc="<?php echo Miku_Song_Vc($mikuVocal); ?>">
      <div class="item-headline"><i class="fas fa-compact-disc"></i><span>今日の一曲</span></div>
      <div class="miku-today-body">
        <span class="miku-today-disc" aria-hidden="true"></span>
        <div class="miku-today-info">
          <b class="miku-today-title"><?php echo $mikuE($mikuA['title']); ?></b>
          <?php if ($mikuBy) : ?><span class="miku-today-by"><?php echo implode(' · ', $mikuBy); ?><?php if (!empty($mikuA['year'])) echo ' · ' . $mikuE($mikuA['year']); ?></span><?php endif; ?>
        </div>
      </div>
      <div class="miku-today-foot">
        <a class="miku-today-post" href="<?php echo $mikuE(getPostPermalinkByRow($mikuRow)); ?>">收录于《<?php echo $mikuE($mikuRow['title']); ?>》</a>
        <?php if ($mikuUrl !== '') : ?><a class="miku-today-listen" href="<?php echo $mikuE($mikuUrl); ?>" target="_blank" rel="noopener nofollow">试听 ↗</a><?php endif; ?>
      </div>
    </div>
<?php endif; endif; ?>
