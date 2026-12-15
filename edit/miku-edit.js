/* Butterfly-Miku: 编辑器里的「歌曲卡片」「歌词块」按钮。插入写好格式的短代码，并选中「曲名」方便直接改。 */
$(function () {
  var row = $('#wmd-button-row');
  var text = document.getElementById('text');
  if (!row.length || !text || $('#b-wmd-miku-song').length) return;

  var NOTE = '<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path fill="#39C5BB" d="M9 3v11.3A3.5 3.5 0 1 0 11 17.5V8h6V3z"/><path fill="#E12885" d="M19.5 12.5l.8 1.7 1.7.8-1.7.8-.8 1.7-.8-1.7-1.7-.8 1.7-.8z"/></svg>';
  var LYRICS = '<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><rect x="3" y="4" width="2.2" height="16" rx="1.1" fill="#39C5BB"/><rect x="8" y="5" width="13" height="2" rx="1" fill="#707070"/><rect x="8" y="9" width="10" height="2" rx="1" fill="#A0A0A0"/><rect x="8" y="13" width="13" height="2" rx="1" fill="#707070"/><rect x="8" y="17" width="10" height="2" rx="1" fill="#A0A0A0"/></svg>';

  var TEMPLATES = {
    'b-wmd-miku-song': '[song title="曲名" producer="作者" vocal="初音ミク" year="" url=""]',
    'b-wmd-miku-lyrics': '[lyrics title="曲名" vocal="初音ミク" trans="1"]\n第一行原文\n第一行译文\n\n第二段原文\n第二段译文\n[/lyrics]'
  };

  var html =
    '<li class="wmd-spacer wmd-spacer-miku"></li>' +
    '<li class="wmd-button custom" id="b-wmd-miku-song" title="歌曲卡片 [song]：只有 title 必填">' + NOTE + '</li>' +
    '<li class="wmd-button custom" id="b-wmd-miku-lyrics" title="歌词块 [lyrics]：空一行分段；trans=&quot;1&quot; 表示两行一对（原文 + 译文）">' + LYRICS + '</li>';
  var anchor = row.find('#wmd-fullscreen-button');
  if (anchor.length) anchor.before(html); else row.append(html);

  // 插到光标处；短代码要单独成段，前后补空行
  function insert(snippet) {
    var start = text.selectionStart, end = text.selectionEnd, v = text.value;
    var before = v.slice(0, start), after = v.slice(end);
    var pre = before === '' || /\n\n$/.test(before) ? '' : (/\n$/.test(before) ? '\n' : '\n\n');
    var post = after === '' || /^\n\n/.test(after) ? '\n' : (/^\n/.test(after) ? '\n' : '\n\n');
    var block = pre + snippet + post;
    var top = text.scrollTop;
    text.value = before + block + after;
    var at = before.length + pre.length + snippet.indexOf('曲名');
    text.focus();
    text.setSelectionRange(at, at + 2);
    text.scrollTop = top;
    $(text).trigger('input').trigger('change');
  }

  row.on('click', '#b-wmd-miku-song, #b-wmd-miku-lyrics', function () {
    insert(TEMPLATES[this.id]);
  });
});
