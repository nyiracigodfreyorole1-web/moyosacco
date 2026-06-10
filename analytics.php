<?php
$page = 'analytics';
require_once __DIR__ . '/db_init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>Analytics - Moyo Cooperative Savings & Credit Society</title>
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body>
  <div class="site-wrapper">
    <nav class="navbar">
      <div class="nav-container">
        <a href="home.php" class="logo">
          <img src="assets/logo.png" alt="Moyo Cooperative logo" class="logo-img">
          <span class="logo-text">Moyo Cooperative</span>
        </a>
        <div class="nav-menu">
          <a href="home.php" class="nav-link">Home</a>
          <a href="about.php" class="nav-link">About</a>
          <a href="services.php" class="nav-link">Services</a>
          <a href="analytics.php" class="nav-link active">Analytics</a>
          <a href="contact.php" class="nav-link">Contact</a>
          <a href="chat.php" class="nav-link nav-highlight">Chat</a>
        </div>
      </div>
    </nav>

    <header class="page-header">
      <h1>Analytics & Reports</h1>
      <p>Member Growth and Performance Insights</p>
    </header>

    <main class="content page-content">
      <section class="analytics-section">
        <h2>Analytics Summary</h2>
        
        <div class="analytics-card">
          <div class="analytics-header">
            <h3>Average No of Members Annually</h3>
            <div class="period-selector">
              <label for="chartPeriod">Select Chart Period:</label>
              <select id="chartPeriod" onchange="updateChart()">
                <option value="full">Full History (2001-2026)</option>
                <option value="last10">Last 10 Years</option>
                <option value="last5">Last 5 Years</option>
                <option value="recent">Recent 3 Years</option>
              </select>
            </div>
          </div>
          <div class="chart-container">
            <canvas id="memberGrowthChart"></canvas>
          </div>
          <div class="chart-source">Sources: API</div>
        </div>

        <div class="analytics-metrics">
          <div class="metric-card">
            <h4>Peak Membership</h4>
            <p class="metric-value">20,760</p>
            <p class="metric-detail">Achieved in 2024</p>
          </div>
          <div class="metric-card">
            <h4>Growth Rate</h4>
            <p class="metric-value">+15%</p>
            <p class="metric-detail">Year-over-year (2023-2024)</p>
          </div>
          <div class="metric-card">
            <h4>Member Retention</h4>
            <p class="metric-value">94%</p>
            <p class="metric-detail">Annual retention rate</p>
          </div>
          <div class="metric-card">
            <h4>New Members (2026)</h4>
            <p class="metric-value">1,200+</p>
            <p class="metric-detail">Year to date</p>
          </div>
        </div>

        <div class="analytics-breakdown">
          <h3>Membership Composition</h3>
          <div class="breakdown-grid">
            <div class="breakdown-item">
              <div class="breakdown-icon">👤</div>
              <h4>Individual Members</h4>
              <p class="breakdown-number">20,760</p>
              <p class="breakdown-percent">89%</p>
            </div>
            <div class="breakdown-item">
              <div class="breakdown-icon">👥</div>
              <h4>Group Members</h4>
              <p class="breakdown-number">2,556</p>
              <p class="breakdown-percent">11%</p>
            </div>
            <div class="breakdown-item">
              <div class="breakdown-icon">📊</div>
              <h4>Savings Accounts</h4>
              <p class="breakdown-number">23,290</p>
              <p class="breakdown-percent">Active</p>
            </div>
            <div class="breakdown-item">
              <div class="breakdown-icon">🏦</div>
              <h4>Branch Coverage</h4>
              <p class="breakdown-number">6</p>
              <p class="breakdown-percent">Branches</p>
            </div>
          </div>
        </div>

        <div class="growth-highlights">
          <h3>Growth Highlights</h3>
          <ul class="highlights-list">
            <li><strong>1st March 2003:</strong> Moyo Cooperative founded with focus on financial inclusion</li>
            <li><strong>2003-2010:</strong> Steady foundation building with gradual member growth</li>
            <li><strong>2010-2015:</strong> Expansion phase with introduction of multiple branches</li>
            <li><strong>2015-2020:</strong> Consolidation period with consistent performance</li>
            <li><strong>2020-2023:</strong> Rapid growth driven by increased awareness and digital services</li>
            <li><strong>2023-2024:</strong> Peak membership of 20,760 with strong member retention</li>
            <li><strong>2024-2026:</strong> Sustainable growth maintaining high engagement levels</li>
          </ul>
        </div>
      </section>

      <section class="member-statistics">
        <h2>Member Statistical Data</h2>
        
        <div class="stats-cards-grid">
          <div class="stat-card">
            <div class="stat-icon">👤</div>
            <h4>Individuals</h4>
            <p class="stat-number">20,760</p>
          </div>
          <div class="stat-card">
            <div class="stat-icon">👥</div>
            <h4>Groups</h4>
            <p class="stat-number">2,556</p>
          </div>
          <div class="stat-card">
            <div class="stat-icon">🏦</div>
            <h4>Branches</h4>
            <p class="stat-number">6</p>
          </div>
          <div class="stat-card">
            <div class="stat-icon">💳</div>
            <h4>Savings A/C</h4>
            <p class="stat-number">23,290</p>
          </div>
          <div class="stat-card stat-card-highlight">
            <div class="stat-icon">💰</div>
            <h4>Total Collaterals</h4>
            <p class="stat-number">KES 5.53B</p>
          </div>
          <div class="stat-card stat-card-highlight">
            <div class="stat-icon">👨‍💼</div>
            <h4>Share Holders</h4>
            <p class="stat-number">19,026</p>
          </div>
          <div class="stat-card stat-card-highlight">
            <div class="stat-icon">📊</div>
            <h4>Share Amount</h4>
            <p class="stat-number">KES 1.36B</p>
          </div>
          <div class="stat-card stat-card-highlight">
            <div class="stat-icon">💎</div>
            <h4>Total Members Savings</h4>
            <p class="stat-number">KES 7.03B</p>
          </div>
        </div>

        <div class="demographics-section">
          <h3>Member Demographics</h3>
          <div class="charts-grid">
            <div class="chart-wrapper">
              <h4>Distribution by Gender</h4>
              <canvas id="genderChart"></canvas>
              <div class="chart-legend">
                <div class="legend-item"><span class="legend-color" style="background: #00BCD4;"></span> Male: 15,334</div>
                <div class="legend-item"><span class="legend-color" style="background: #FF6B9D;"></span> Female: 5,380</div>
                <div class="legend-item"><span class="legend-color" style="background: #999;"></span> Other: 44</div>
              </div>
            </div>
            <div class="chart-wrapper">
              <h4>Distribution by Age Group</h4>
              <canvas id="ageChart"></canvas>
              <div class="chart-legend">
                <div class="legend-item"><span class="legend-color" style="background: #4A90E2;"></span> 18 and Below: 10,483</div>
                <div class="legend-item"><span class="legend-color" style="background: #2C3E50;"></span> 19 to 60: 9,280</div>
                <div class="legend-item"><span class="legend-color" style="background: #52C41A;"></span> 60 and Above: 997</div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h4>Moyo Cooperative</h4>
        <p>Savings & Credit Society Ltd</p>
        <p>Empowering Communities Through Finance</p>
      </div>
      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="analytics.php">Analytics</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h4>Contact Info</h4>
        <p>📍 Nairobi, Kenya</p>
        <p>📞 +254 20 1234 5678</p>
        <p>✉️ info@moyosacco.co.ke</p>
      </div>
      <div class="footer-section">
        <h4>Follow Us</h4>
        <p>Facebook | Twitter | LinkedIn</p>
      </div>
    </div>
    <div class="footer-bottom">
      <small>&copy; 2026 Moyo Cooperative Savings & Credit Society. All rights reserved.</small>
    </div>
  </footer>

  <script>
    // Member growth data from 1st March 2003 to 2026
    const fullData = {
      years: ['2003', '2004', '2006', '2008', '2010', '2012', '2014', '2016', '2018', '2020', '2021', '2022', '2023', '2024', '2025', '2026'],
      members: [150, 200, 280, 380, 520, 850, 1200, 1800, 2400, 3200, 4500, 6200, 8900, 15200, 20760, 20900]
    };

    function getChartData(period) {
      switch(period) {
        case 'last10':
          const last10Start = fullData.years.indexOf('2016');
          return {
            years: fullData.years.slice(last10Start),
            members: fullData.members.slice(last10Start)
          };
        case 'last5':
          const last5Start = fullData.years.indexOf('2021');
          return {
            years: fullData.years.slice(last5Start),
            members: fullData.members.slice(last5Start)
          };
        case 'recent':
          const recentStart = fullData.years.indexOf('2023');
          return {
            years: fullData.years.slice(recentStart),
            members: fullData.members.slice(recentStart)
          };
        default:
          return fullData;
      }
    }

    let chart = null;

    function initChart() {
      const ctx = document.getElementById('memberGrowthChart').getContext('2d');
      const data = getChartData('full');
      
      chart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: data.years,
          datasets: [{
            label: 'Active Members',
            data: data.members,
            borderColor: '#1e5a96',
            backgroundColor: 'rgba(30, 90, 150, 0.05)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#1e5a96',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointHoverRadius: 7
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              display: true,
              position: 'bottom'
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'No. of Members'
              },
              ticks: {
                callback: function(value) {
                  if (value >= 1000) {
                    return (value / 1000) + 'k';
                  }
                  return value;
                }
              }
            },
            x: {
              title: {
                display: true,
                text: 'Years'
              }
            }
          }
        }
      });
    }

    function updateChart() {
      const period = document.getElementById('chartPeriod').value;
      const data = getChartData(period);
      
      chart.data.labels = data.years;
      chart.data.datasets[0].data = data.members;
      chart.update();
    }

    // Initialize demographic charts
    function initDemographicCharts() {
      // Gender Distribution Chart
      const genderCtx = document.getElementById('genderChart').getContext('2d');
      new Chart(genderCtx, {
        type: 'doughnut',
        data: {
          labels: ['Male', 'Female', 'Other'],
          datasets: [{
            data: [15334, 5380, 44],
            backgroundColor: ['#00BCD4', '#FF6B9D', '#999'],
            borderColor: '#fff',
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: false
            }
          }
        }
      });

      // Age Group Distribution Chart
      const ageCtx = document.getElementById('ageChart').getContext('2d');
      new Chart(ageCtx, {
        type: 'doughnut',
        data: {
          labels: ['18 and Below', '19 to 60', '60 and Above'],
          datasets: [{
            data: [10483, 9280, 997],
            backgroundColor: ['#4A90E2', '#2C3E50', '#52C41A'],
            borderColor: '#fff',
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: false
            }
          }
        }
      });
    }

    // Initialize chart on page load
    document.addEventListener('DOMContentLoaded', function() {
      initChart();
      initDemographicCharts();
    });
  </script>
</body>
</html>
