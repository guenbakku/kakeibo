<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<footer class="footer">
    <div class="container">
        <div class="text-muted">
            <div><?= settings('site_name'); ?> v<?= settings('version'); ?> &copy; 2016</div>
            <?php if ($this->auth->is_authenticated()): ?>
                <div>
                    <?= form_open(base_url().'user/logout', ['id' => 'logout']); ?>
                        <a onclick="$('form#logout').submit(); return false" href="">
                            <?= $this->auth->user('fullname'); ?>
                            (Logout)
                        </a>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</footer>
