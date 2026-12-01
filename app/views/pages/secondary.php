<?php
$stages = require APP_PATH . '/data/academic-stages.php';
$stage  = $stages['secondary'];
partial('academic-stage', ['stage' => $stage]);
