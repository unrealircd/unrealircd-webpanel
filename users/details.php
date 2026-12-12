<?php
require_once "../inc/common.php";
require_once "../inc/connection.php";
require_once "../inc/header.php";

$title = "User Lookup";
$nickname = "";
$nick = NULL;
if (isset($_GET['nick']))
{
	$nickname = is_string($_GET['nick']) ? $_GET['nick'] : "";
	$nick = $rpc->user()->get($nickname);
	if (!$nick)
	{
		Message::Fail("Could not find user: \"$nickname\"");
	} else {
		$nickname = $nick->name;
		$title .= " for \"" . $nickname . "\"";
	}
}
?>
<title><?php echo h($title); ?></title>
<h4><?php echo h($title); ?></h4>
<br>
<form method="get" action="details.php">
  <div class="input-group short-form-control">
    <input class="short-form-control" id="nick" name="nick" type="text" value="<?php echo h($nickname); ?>">
    <div class="input-group-append">
      <br><button type="submit" class="btn btn-primary">Go</button>
    </div>
  </div>
</form>

<?php if (!$nick)
{
	require_once "../inc/footer.php";
	return;
}

?>
<br>
<div class="container-xxl">
  <div class="row">
    <div class="col-sm-3">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Basic Information</h5>
          <p class="card-text"><?php generate_html_whois($nick); ?></p>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">User Settings</h5>
          <p class="card-text"><?php generate_html_usersettings($nick); ?></p>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Channels</h5>
            <p class="card-text"><?php generate_html_userchannels($nick); ?></p>
          </div>
        </div>
      </div>
  </div>

  <?php
  $nick_json = json_encode(
      $nick,
      JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
  );
  if ($nick_json === false)
      $nick_json = "Erreur json_encode : " . json_last_error_msg();
  ?>
  <div class="row mt-3">
    <div class="col-sm-10">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title mb-0">
              <a data-toggle="collapse" data-bs-toggle="collapse" href="#user-json-log" role="button" aria-expanded="false" aria-controls="user-json-log">
                Raw JSON response
              </a>
            </h5>
            <button type="button" class="btn btn-sm btn-secondary" onclick="copyUserJson(this)">Copy</button>
          </div>
          <div class="collapse" id="user-json-log">
            <pre id="user-json-pre" style="max-height:500px; overflow:auto; background:#1e1e1e; color:#d4d4d4; padding:12px; border-radius:4px; font-size:12px; white-space:pre-wrap; word-break:break-all;"><?php echo h($nick_json); ?></pre>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
function copyUserJson(btn) {
  var txt = document.getElementById('user-json-pre').textContent;
  navigator.clipboard.writeText(txt).then(function () {
    var old = btn.textContent;
    btn.textContent = 'Copied !';
    setTimeout(function () { btn.textContent = old; }, 1500);
  });
}
</script>
<?php require_once UPATH.'/inc/footer.php'; ?>
