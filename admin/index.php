<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();
require_admin();

$db = new Database();

$totalRow = $db->fetchOne('SELECT COUNT(id) AS total_count FROM design_data');
$totalDrawings = (int) ($totalRow['total_count'] ?? 0);

$statusRows = $db->fetchAll('SELECT status, COUNT(id) AS status_count FROM design_data GROUP BY status');
$statusCounts = [
    DWG_STATUS_STARTED          => 0,
    DWG_STATUS_SUBMITTED        => 0,
    DWG_STATUS_CHANGE_REQUESTED => 0,
    DWG_STATUS_APPROVED         => 0,
    DWG_STATUS_OBSOLETE         => 0,
];
$statusChartData = [];
foreach ($statusRows as $row) {
    $st = (string) $row['status'];
    $cnt = (int) $row['status_count'];
    $statusCounts[$st] = $cnt;
    $statusChartData[] = ['name' => $st, 'value' => $cnt];
}

$pendingCount = $statusCounts[DWG_STATUS_STARTED]
    + $statusCounts[DWG_STATUS_SUBMITTED]
    + $statusCounts[DWG_STATUS_CHANGE_REQUESTED];

$userRows = $db->fetchAll('SELECT role, COUNT(id) AS role_count FROM users WHERE delete_status = 1 GROUP BY role');
$userChartData = [];
$activeUsersRow = $db->fetchOne('SELECT COUNT(id) AS active_count FROM users WHERE delete_status = 1 AND status = 1');
$activeUsers = (int) ($activeUsersRow['active_count'] ?? 0);
foreach ($userRows as $row) {
    $userChartData[] = ['name' => (string) $row['role'], 'value' => (int) $row['role_count']];
}

$progressRows = $db->fetchAll(
    "SELECT DATE_FORMAT(CONVERT_TZ(created_on, '+00:00', '+05:30'), '%Y-%m-%d') AS day_label, status, COUNT(id) AS status_count
     FROM design_data
     GROUP BY day_label, status
     ORDER BY day_label ASC"
);
$db->close();

$progressSeries = [
    DWG_STATUS_STARTED          => [],
    DWG_STATUS_SUBMITTED        => [],
    DWG_STATUS_CHANGE_REQUESTED => [],
    DWG_STATUS_APPROVED         => [],
    DWG_STATUS_OBSOLETE         => [],
];
$allDatesMap = [];
foreach ($progressRows as $row) {
    $day = (string) ($row['day_label'] ?? '');
    if ($day === '') {
        continue;
    }
    $allDatesMap[$day] = true;
    $st = (string) $row['status'];
    if (array_key_exists($st, $progressSeries)) {
        $progressSeries[$st][$day] = (int) $row['status_count'];
    }
}
$sortedDates = array_keys($allDatesMap);
sort($sortedDates);

$stackedSeriesPayload = [];
foreach ($progressSeries as $statusKey => $dayCounts) {
    $values = [];
    foreach ($sortedDates as $d) {
        $values[] = $dayCounts[$d] ?? 0;
    }
    $stackedSeriesPayload[$statusKey] = $values;
}

$pageTitle = 'Dashboard';
$loadCharts = true;
$breadcrumbs = [
    ['title' => 'Portal', 'url' => BASE_URL . 'admin/index.php'],
    ['title' => 'Dashboard', 'url' => '#'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
  <?php require __DIR__ . '/includes/css.php'; ?>
</head>
<body>
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <div class="page-header">
    <div>
      <h1 class="page-header__title">Welcome back, <?= e($_SESSION['username']) ?></h1>
      <p class="page-header__subtitle">Live overview of drawing numbers, review progress, and team activity.</p>
    </div>
    <div class="flex gap-2">
      <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="btn btn--primary">
        <?= icon_svg('plus', 'icon icon--sm') ?>
        <span>New Drawing No.</span>
      </a>
      <a href="<?= e(BASE_URL) ?>admin/file.php" class="btn btn--secondary">
        <?= icon_svg('clock', 'icon icon--sm') ?>
        <span>Pending Queue</span>
      </a>
    </div>
  </div>

  <!-- KPI Strip -->
  <section class="kpi-grid" aria-label="Key metrics">
    <article class="kpi-card">
      <div class="kpi-card__top">
        <span class="kpi-card__label">Total Drawings</span>
        <span class="kpi-card__icon"><?= icon_svg('file-spreadsheet') ?></span>
      </div>
      <div class="kpi-card__value"><?= e((string) $totalDrawings) ?></div>
      <div class="kpi-card__meta">All generated revisions</div>
    </article>

    <article class="kpi-card">
      <div class="kpi-card__top">
        <span class="kpi-card__label">In Progress</span>
        <span class="kpi-card__icon"><?= icon_svg('clock') ?></span>
      </div>
      <div class="kpi-card__value"><?= e((string) $pendingCount) ?></div>
      <div class="kpi-card__meta"><?= e((string) $statusCounts[DWG_STATUS_SUBMITTED]) ?> submitted &middot; <?= e((string) $statusCounts[DWG_STATUS_STARTED]) ?> started</div>
    </article>

    <article class="kpi-card">
      <div class="kpi-card__top">
        <span class="kpi-card__label">Change Requested</span>
        <span class="kpi-card__icon"><?= icon_svg('alert-circle') ?></span>
      </div>
      <div class="kpi-card__value"><?= e((string) $statusCounts[DWG_STATUS_CHANGE_REQUESTED]) ?></div>
      <div class="kpi-card__meta">Awaiting designer revision</div>
    </article>

    <article class="kpi-card">
      <div class="kpi-card__top">
        <span class="kpi-card__label">Approved</span>
        <span class="kpi-card__icon"><?= icon_svg('check-circle') ?></span>
      </div>
      <div class="kpi-card__value"><?= e((string) $statusCounts[DWG_STATUS_APPROVED]) ?></div>
      <div class="kpi-card__meta">
        <?= $totalDrawings > 0 ? e((string) round(($statusCounts[DWG_STATUS_APPROVED] / $totalDrawings) * 100)) . '% of all revisions' : 'No drawings yet' ?>
      </div>
    </article>

    <article class="kpi-card">
      <div class="kpi-card__top">
        <span class="kpi-card__label">Active Users</span>
        <span class="kpi-card__icon"><?= icon_svg('users') ?></span>
      </div>
      <div class="kpi-card__value"><?= e((string) $activeUsers) ?></div>
      <div class="kpi-card__meta">Enabled portal accounts</div>
    </article>
  </section>

  <!-- Analytics Charts -->
  <section class="charts-grid" aria-label="Analytics charts">
    <article class="card">
      <div class="card__header">
        <div>
          <h2 class="card__title">Drawing Status Breakdown</h2>
          <p class="card__subtitle">Distribution across lifecycle stages</p>
        </div>
      </div>
      <div class="card__body">
        <div id="statusPieChart" style="height:340px;width:100%;"></div>
      </div>
    </article>

    <article class="card">
      <div class="card__header">
        <div>
          <h2 class="card__title">Team Roles</h2>
          <p class="card__subtitle">Active &amp; pending users by role</p>
        </div>
      </div>
      <div class="card__body">
        <div id="userRoleChart" style="height:340px;width:100%;"></div>
      </div>
    </article>

    <article class="card charts-grid__full">
      <div class="card__header">
        <div>
          <h2 class="card__title">Work in Progress Timeline</h2>
          <p class="card__subtitle">Daily drawings created (IST), grouped by current status</p>
        </div>
      </div>
      <div class="card__body">
        <div id="progressTimelineChart" style="height:380px;width:100%;"></div>
      </div>
    </article>
  </section>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php require __DIR__ . '/includes/js.php'; ?>

  <script>
    (function () {
      const statusData = <?= json_encode($statusChartData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const userData = <?= json_encode($userChartData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const dates = <?= json_encode($sortedDates, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const progressSeries = <?= json_encode($stackedSeriesPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

      const statusColors = {
        'STARTED': '#0284C7',
        'SUBMITTED': '#2563EB',
        'CHANGE REQUESTED': '#D97706',
        'APPROVED': '#059669',
        'OBSOLETE': '#DC2626',
        'PENDING APPROVAL': '#6366F1'
      };

      const roleColors = ['#0052CC', '#059669', '#D97706', '#6366F1', '#64748B'];

      const statusChart = echarts.init(document.getElementById('statusPieChart'));
      const userChart = echarts.init(document.getElementById('userRoleChart'));
      const timelineChart = echarts.init(document.getElementById('progressTimelineChart'));

      function getPalette() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
          text: isDark ? '#F8FAFC' : '#0F172A',
          muted: isDark ? '#94A3B8' : '#475569',
          border: isDark ? '#25344E' : '#E2E8F0',
          surface: isDark ? '#131C2E' : '#FFFFFF',
          tooltipBg: isDark ? '#1B273F' : '#FFFFFF'
        };
      }

      function renderCharts() {
        const p = getPalette();
        const tooltipBase = {
          backgroundColor: p.tooltipBg,
          borderColor: p.border,
          borderWidth: 1,
          textStyle: { color: p.text, fontFamily: 'Fira Sans, sans-serif' }
        };

        statusChart.setOption({
          tooltip: { ...tooltipBase, trigger: 'item', formatter: '{b}: <b>{c}</b> ({d}%)' },
          legend: { bottom: 0, textStyle: { color: p.muted, fontFamily: 'Fira Sans, sans-serif', fontSize: 12 } },
          series: [{
            name: 'Drawing Status',
            type: 'pie',
            radius: ['46%', '72%'],
            center: ['50%', '44%'],
            itemStyle: { borderRadius: 6, borderColor: p.surface, borderWidth: 2 },
            label: { show: false },
            emphasis: { label: { show: true, fontSize: 16, fontWeight: 700, color: p.text } },
            data: statusData.map(item => ({
              ...item,
              itemStyle: { color: statusColors[item.name] || '#64748B' }
            }))
          }]
        }, true);

        userChart.setOption({
          color: roleColors,
          tooltip: { ...tooltipBase, trigger: 'item', formatter: '{b}: <b>{c}</b> ({d}%)' },
          legend: { bottom: 0, textStyle: { color: p.muted, fontFamily: 'Fira Sans, sans-serif', fontSize: 12 } },
          series: [{
            name: 'Users by Role',
            type: 'pie',
            radius: ['46%', '72%'],
            center: ['50%', '44%'],
            itemStyle: { borderRadius: 6, borderColor: p.surface, borderWidth: 2 },
            label: { show: false },
            emphasis: { label: { show: true, fontSize: 16, fontWeight: 700, color: p.text } },
            data: userData
          }]
        }, true);

        timelineChart.setOption({
          tooltip: { ...tooltipBase, trigger: 'axis', axisPointer: { type: 'shadow' } },
          legend: { bottom: 38, textStyle: { color: p.muted, fontFamily: 'Fira Sans, sans-serif', fontSize: 12 } },
          grid: { left: 42, right: 20, top: 20, bottom: 92 },
          dataZoom: [
            { type: 'slider', height: 22, bottom: 6, borderColor: p.border, textStyle: { color: p.muted } },
            { type: 'inside' }
          ],
          xAxis: {
            type: 'category',
            data: dates,
            axisLine: { lineStyle: { color: p.border } },
            axisLabel: { color: p.muted, fontFamily: 'Fira Code, monospace', fontSize: 11 }
          },
          yAxis: {
            type: 'value',
            minInterval: 1,
            splitLine: { lineStyle: { color: p.border, type: 'dashed' } },
            axisLabel: { color: p.muted, fontFamily: 'Fira Code, monospace', fontSize: 11 }
          },
          series: [
            { name: 'Started', type: 'bar', stack: 'total', itemStyle: { color: statusColors['STARTED'] }, data: progressSeries['STARTED'] || [] },
            { name: 'Submitted', type: 'bar', stack: 'total', itemStyle: { color: statusColors['SUBMITTED'] }, data: progressSeries['SUBMITTED'] || [] },
            { name: 'Change Requested', type: 'bar', stack: 'total', itemStyle: { color: statusColors['CHANGE REQUESTED'] }, data: progressSeries['CHANGE REQUESTED'] || [] },
            { name: 'Approved', type: 'bar', stack: 'total', itemStyle: { color: statusColors['APPROVED'] }, data: progressSeries['APPROVED'] || [] },
            { name: 'Obsolete', type: 'bar', stack: 'total', itemStyle: { color: statusColors['OBSOLETE'] }, data: progressSeries['OBSOLETE'] || [] }
          ]
        }, true);
      }

      renderCharts();
      window.addEventListener('themechange', renderCharts);
      if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(() => {
          statusChart.resize();
          userChart.resize();
          timelineChart.resize();
        });
        ro.observe(document.getElementById('statusPieChart'));
        ro.observe(document.getElementById('userRoleChart'));
        ro.observe(document.getElementById('progressTimelineChart'));
      }
    })();
  </script>
</body>
</html>
