<?php
function asset(string $p):string{return '/assets/'.ltrim($p,'/');}
function url(string $p=''):string{return '/pages/'.ltrim($p,'/');}
?>