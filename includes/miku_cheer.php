<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
/* miku: 文末「挥应援棒」（functions.php Miku_Cheer_*；点击由 js/miku-fun.js 处理；后台「挥应援棒」可关） */
if ($this->options->mikuCheer !== 'off' && function_exists('Miku_Cheer_Count')) :
    $mikuCheerTotal = Miku_Cheer_Count($this->cid);
?>
<div class="miku-cheer" data-cid="<?php echo (int) $this->cid; ?>" data-url="<?php $this->permalink(); ?>">
  <button type="button" class="miku-cheer-btn" aria-pressed="false">
    <svg class="miku-cheer-stick" viewBox="0 0 24 48" aria-hidden="true"><rect class="glow" x="6" y="1" width="12" height="30" rx="6"/><rect class="core" x="9" y="5" width="6" height="22" rx="3"/><rect class="grip" x="8" y="31" width="8" height="15" rx="2"/></svg>
    <span class="miku-cheer-label">挥应援棒</span>
  </button>
  <p class="miku-cheer-count" aria-live="polite"><b><?php echo $mikuCheerTotal; ?></b> 次应援</p>
</div>
<?php endif; ?>
