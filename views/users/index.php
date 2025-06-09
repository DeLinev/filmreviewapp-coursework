<?php
$this->Title = "Members";
?>

<link rel="stylesheet" href="..\..\css\forms.css" />
<link rel="stylesheet" href="..\..\css\users.css" />

<h1>Members</h1>
<div>
    <form class="search-username-form">
        <input type="text" name="username" id="username" />
        <button class="button">Search</button>
    </form>
    <div id="users">

    </div>
</div>

<script defer src="../../js/users/index.js"></script>