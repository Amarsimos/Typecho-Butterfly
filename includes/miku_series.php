<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
/* miku: 系列文章做成「专辑」卡片，放在正文之后。
 * 文章编辑页「系列 / 专辑」字段（config/custom_config.php themeFields）填同一个名字的文章算一张专辑，
 * 按发布时间排成曲目；当前这篇高亮，标题旁显示 TRACK 02 / 05。样式在 css/miku.css「专辑卡片」。 */
$mikuSeries = trim((string) $this->fields->series);
if ($mikuSeries !== '') :
    $mikuDb = Typecho_Db::get();
    // 名字在 PHP 里去空格后精确比较：MySQL 默认比较忽略大小写，SQLite 不忽略，两边结果要一致
    $mikuTracks = array_values(array_filter($mikuDb->fetchAll($mikuDb->select('table.contents.cid', 'table.contents.title', 'table.contents.slug', 'table.contents.created', 'table.contents.type', 'table.fields.str_value')
        ->from('table.fields')
        ->join('table.contents', 'table.contents.cid = table.fields.cid')
        ->where('table.fields.name = ?', 'series')
        ->where('table.contents.type = ?', 'post')
        ->where('table.contents.status = ?', 'publish')
        ->where('table.contents.created <= ?', time()) // 定时发布、还没到时间的不算
        ->where('table.contents.password IS NULL OR table.contents.password = ?', '')
        ->order('table.contents.created', Typecho_Db::SORT_ASC)), function ($t) use ($mikuSeries) {
        return trim((string) $t['str_value']) === $mikuSeries;
    }));
    $mikuTracks = array_slice($mikuTracks, 0, 99);
    $mikuTotal = count($mikuTracks);
    $mikuIndex = 0;
    foreach ($mikuTracks as $mikuI => $mikuTrack) {
        if ((int) $mikuTrack['cid'] === (int) $this->cid) $mikuIndex = $mikuI + 1;
    }
    $mikuEsc = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    if ($mikuTotal > 0) : ?>
    <nav class="miku-album" aria-label="<?php echo $mikuEsc('系列：' . $mikuSeries); ?>">
      <div class="miku-album-head">
        <div class="miku-album-disc" aria-hidden="true"></div>
        <div class="miku-album-meta">
          <span class="miku-album-eyebrow">ALBUM<small>系列</small></span>
          <strong class="miku-album-name"><?php echo $mikuEsc($mikuSeries); ?></strong>
          <?php if ($mikuIndex > 0) : ?><span class="miku-album-count">TRACK <b><?php printf('%02d', $mikuIndex); ?></b> / <?php printf('%02d', $mikuTotal); ?></span><?php endif; ?>
        </div>
      </div>
      <ol class="miku-album-list">
        <?php foreach ($mikuTracks as $mikuI => $mikuTrack) : $mikuCur = (int) $mikuTrack['cid'] === (int) $this->cid; ?>
        <li<?php if ($mikuCur) echo ' class="is-current"'; ?>>
          <span class="no"><?php printf('%02d', $mikuI + 1); ?></span>
          <?php if ($mikuCur) : ?><span class="title" aria-current="page"><?php echo $mikuEsc($mikuTrack['title']); ?></span>
          <?php else : ?><a class="title" href="<?php echo $mikuEsc(getPostPermalinkByRow($mikuTrack)); ?>"><?php echo $mikuEsc($mikuTrack['title']); ?></a><?php endif; ?>
          <time datetime="<?php echo date('c', $mikuTrack['created']); ?>"><?php echo date('Y.m.d', $mikuTrack['created']); ?></time>
        </li>
        <?php endforeach; ?>
      </ol>
    </nav>
<?php endif; endif; ?>
