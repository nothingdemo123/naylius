<?php include 'includes/header.php';?>

<head>
    <title>Admin: Dashboard</title>

    <script>
(function(w,d,s,g,js,fs){
  g=w.gapi||(w.gapi={});g.analytics={q:[],ready:function(f){this.q.push(f);}};
  js=d.createElement(s);fs=d.getElementsByTagName(s)[0];
  js.src='https://apis.google.com/js/platform.js';
  fs.parentNode.insertBefore(js,fs);js.onload=function(){g.load('analytics');};
}(window,document,'script'));
</script>
</head>




<div class="page-content">
<h1>Admin: Dashboard</h1>
<div class="dashboard-outer">
  <a href="properties.php?type=Sales">
  <div class="dashboard-section">
  <p><img src="/naylius/admin/images/icons/property.png"></p>
    <h3>Sales</h3>
  </div>
    </a>
    <a href="properties.php?type=Lettings">
  <div class="dashboard-section">
  <p><img src="/naylius/admin/images/icons/property.png"></p>
    <h3>Lettings</h3>
  </div>
    </a>
      <a href="form-submissions.php">
  <div class="dashboard-section">
  <p><img src="/naylius/admin/images/icons/contact-message.png"></p>
    <h3>Submissions</h3>
  </div>
    </a>
<a href="page-management.php">
	<div class="dashboard-section">
		<p><img src="/naylius/admin/images/icons/page-man.png"></p>
		<h3>Pages</h3>
	</div>
	</a>
	<a href="user-management.php">

	<div class="dashboard-section">
	<p><img src="/naylius/admin/images/icons/user-man.png"></p>
		<h3>Users</h3>
	</div>
		</a>

	<a href="account-settings.php">
		<div class="dashboard-section">
		<p><img src="/naylius/admin/images/icons/acc-settings.png"></p>
		<h3>Account</h3>
	</div>
		</a>

</div>

<div id="embed-api-auth-container"></div>
<div id="chart-container"></div>
<div id="view-selector-container"></div>
</div>


<script>

gapi.analytics.ready(function() {

  /**
   * Authorize the user immediately if the user has already granted access.
   * If no access has been created, render an authorize button inside the
   * element with the ID "embed-api-auth-container".
   */
  gapi.analytics.auth.authorize({
    container: 'embed-api-auth-container',
    clientid: ''
  });


  /**
   * Create a new ViewSelector instance to be rendered inside of an
   * element with the id "view-selector-container".
   */
  var viewSelector = new gapi.analytics.ViewSelector({
    container: 'view-selector-container'
  });

  // Render the view selector to the page.
  viewSelector.execute();


  /**
   * Create a new DataChart instance with the given query parameters
   * and Google chart options. It will be rendered inside an element
   * with the id "chart-container".
   */
  var dataChart = new gapi.analytics.googleCharts.DataChart({
    query: {
      metrics: 'ga:sessions',
      dimensions: 'ga:date',
      'start-date': '30daysAgo',
      'end-date': 'yesterday'
    },
    chart: {
      container: 'chart-container',
      type: 'LINE',
      options: {
        width: '100%'
      }
    }
  });


  /**
   * Render the dataChart on the page whenever a new view is selected.
   */
  viewSelector.on('change', function(ids) {
    dataChart.set({query: {ids: ids}}).execute();
  });

});
</script>

<?php include 'includes/footer.php';?>

       






