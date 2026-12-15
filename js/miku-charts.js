/* Typecho-Butterfly-Miku — Mermaid and Chart.js colours.
 * Loaded from includes/miku_stage.php only when Mermaid or Chart.js is switched on. */
(() => {
  if (window.__mikuCharts) return;
  window.__mikuCharts = true;

  /* Theme colours for Mermaid and Chart.js, read from the CSS tokens so day and
   * night follow css/miku.css. includes/mermaid.php and includes/chartjs.php call these. */
  const token = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
  const PALETTE = ['--vc-miku', '--vc-luka', '--vc-rin', '--vc-kaito', '--vc-meiko', '--vc-len'];
  const alpha = (hex, a) => {
    const m = /^#?([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(hex);
    return m ? 'rgba(' + parseInt(m[1], 16) + ', ' + parseInt(m[2], 16) + ', ' + parseInt(m[3], 16) + ', ' + a + ')' : hex;
  };

  window.mikuMermaidTheme = (isDark) => ({
    theme: 'base',
    themeVariables: Object.assign({
      darkMode: isDark,
      fontFamily: token('--miku-font-body'),
      fontSize: '15px',
      primaryTextColor: token('--miku-ink-strong'),
      textColor: token('--miku-ink-strong'),
      lineColor: token('--miku-teal-ink'),
      primaryBorderColor: token('--miku-teal'),
      secondaryBorderColor: token('--miku-pink'),
      tertiaryBorderColor: '#e0b54a',
      noteBorderColor: '#e0b54a'
    }, isDark ? {
      background: '#0c1730',
      mainBkg: '#10294a',
      primaryColor: '#10294a',
      secondaryColor: '#3a1634',
      tertiaryColor: '#2c2914',
      noteBkgColor: '#2c2914',
      noteTextColor: '#fdfdfd',
      edgeLabelBackground: '#0c1730',
      clusterBkg: '#0a1a33',
      clusterBorder: token('--miku-teal')
    } : {
      background: '#ffffff',
      mainBkg: '#e6f8f6',
      primaryColor: '#e6f8f6',
      secondaryColor: '#ffe4f1',
      tertiaryColor: '#fff4d6',
      noteBkgColor: '#fff4d6',
      noteTextColor: '#1d282d',
      edgeLabelBackground: '#ffffff',
      clusterBkg: '#f6fcfc',
      clusterBorder: token('--miku-teal')
    })
  });

  /* Chart.js: datasets that set no colour get the VOCALOID palette. */
  window.mikuChartTheme = (Chart, isDark) => {
    window.__mikuChartPalette = PALETTE.map(token);
    window.__mikuChartSurface = token('--miku-surface');
    Chart.defaults.color = token('--miku-ink');
    Chart.defaults.borderColor = isDark ? 'rgba(47, 227, 216, 0.16)' : 'rgba(11, 127, 121, 0.14)';
    Chart.defaults.font.family = token('--miku-font-body');
    if (Chart.defaults.plugins && Chart.defaults.plugins.tooltip) {
      Object.assign(Chart.defaults.plugins.tooltip, {
        backgroundColor: isDark ? 'rgba(0, 8, 33, 0.92)' : 'rgba(29, 40, 45, 0.92)',
        borderColor: token('--miku-teal'),
        borderWidth: 1,
        cornerRadius: 10,
        padding: 10
      });
    }
    if (Chart.__mikuPalette) return;
    Chart.__mikuPalette = true;
    Chart.register({
      id: 'mikuPalette',
      beforeUpdate(chart) {
        const palette = window.__mikuChartPalette || [];
        if (!palette.length) return;
        const type = chart.config.type;
        chart.data.datasets.forEach((ds, i) => {
          const perPoint = ['pie', 'doughnut', 'polarArea'].indexOf(ds.type || type) !== -1;
          const c = palette[i % palette.length];
          if (ds.backgroundColor == null) {
            ds.backgroundColor = perPoint
              ? (ds.data || []).map((_, j) => palette[j % palette.length])
              : alpha(c, (ds.type || type) === 'line' ? 0.18 : 0.72);
          }
          if (ds.borderColor == null) ds.borderColor = perPoint ? window.__mikuChartSurface : c;
          if (ds.pointBackgroundColor == null && (ds.type || type) === 'line') ds.pointBackgroundColor = c;
          if (ds.borderRadius == null && (ds.type || type) === 'bar') ds.borderRadius = 6;
        });
      }
    });
  };
})();
