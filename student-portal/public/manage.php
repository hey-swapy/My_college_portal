<?php
require __DIR__ . '/../app/lib.php';
$u = need('admin','staff');
top('Manage students');
?>
<p>Click a row to fill the form. "Replace all" overwrites every field; "Update filled" changes only what you typed.</p>
<p id="msg" role="status"></p>
<form id="form" class="grid">
<?php foreach (['rollno'=>'Roll no','name'=>'Name','age'=>'Age','email'=>'Email','course'=>'Course','year'=>'Year','phone'=>'Phone'] as $k=>$l)
  echo "<label>$l <input name='$k'" . ($k==='rollno' ? ' required' : '') . "></label>"; ?>
  <button value="PUT">Replace all</button><button value="PATCH">Update filled</button>
  <?php if ($u['role'] === 'admin') echo '<button value="DELETE" class="danger">Delete</button>'; ?>
</form>
<div class="scroll"><table id="list"></table></div>
<script>
const form = document.getElementById('form'), list = document.getElementById('list');
async function load() {
  const rows = await (await fetch('api.php')).json();
  list.innerHTML = '';
  for (const s of rows) {
    const tr = list.insertRow(); tr.tabIndex = 0;
    for (const k of ['rollno','name','course','email']) tr.insertCell().textContent = s[k];
    tr.onclick = tr.onkeydown = ev => {
      if (ev.key && ev.key !== 'Enter') return;
      for (const k in s) if (form.elements[k]) form.elements[k].value = s[k] ?? '';
    };
  }
}
form.onsubmit = async ev => {
  ev.preventDefault();
  const method = ev.submitter?.value;
  if (!method) return;
  const data = Object.fromEntries(new FormData(form));
  if (method === 'DELETE' && !confirm('Delete this student and their account?')) return;
  if (method === 'PATCH') for (const k in data) if (!data[k]) delete data[k];
  const res = await fetch('api.php', {method, body: JSON.stringify(data),
    headers: {'X-CSRF-Token': '<?= $_SESSION['csrf'] ?>'}});
  document.getElementById('msg').textContent = res.status === 419 ? 'Session expired. Reload the page.' : (await res.json()).message;
  load();
};
load();
</script>
