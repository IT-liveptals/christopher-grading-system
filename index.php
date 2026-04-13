<?php
$score=5.0;
if ($score>=4.0) {
  echo 'first class';
} elseif ($score>=3.0) {
  echo 'second class upper';
} elseif ($score>=2.0) {
  echo 'second class lower';
} elseif ($score>=1.0) {
  echo 'third class';
} elseif ($score>=0.5) {
  echo 'probation';
} else {
  echo 'failed';
}
?>