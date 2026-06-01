<?php

$dialog_id = isset($args['id']) ? $args['id'] : 0;
$dialog_content = isset($args['content']) ? $args['content'] : false;
$dialog_form = isset($args['form']) ? $args['form'] : false;
$dialog_links = isset( $args['links']) && sizeof($args['links']) ? $args['links'] : false;

?>

<dialog id="dialog-<?= $dialog_id; ?>">
    <button class="close"></button>
    <div class="wrapper">
        <?php if ($dialog_content) { ?>
            <div class="text-container">
                <?= $dialog_content; ?>
            </div>
        <?php } ?>
        <?php if ($dialog_form) { ?>
            <div class="form-container">
                <?= do_shortcode('[gravityform id="' . $dialog_form . '" title="false" description="false" ajax="true"]'); ?>
            </div>
        <?php } ?>
        <?php if ($dialog_links) { ?>
            <div class="btn-container center">
            <?php for ($i = 0; $i < count($dialog_links); $i++) {
                $dialog_link = $dialog_links[$i];
                ?>
                <a href="<?= $dialog_link['url']; ?>" class="btn btn--primary" data-icon="arrow">
                    <?= $dialog_link['title']; ?>
                </a>
            <?php } ?>
            </div>
        <?php } ?>
    </div>
</dialog>
<div class="dialog-background" id="dialog-<?= $dialog_id; ?>"></div>

<!-- Only run the script on the front-end -->
<?php if (!is_admin()) { ?>
    <script>
        (function() {
            let button = document.querySelector('#button-<?= $dialog_id; ?>');
            let scrollTrigger = document.querySelector('#scroll-trigger-<?= $dialog_id; ?>');
            let attentionTrigger = document.querySelector('#attention-trigger-<?= $dialog_id; ?>');
            let dialog = document.querySelector('dialog#dialog-<?= $dialog_id; ?>');
            let dialogBackground = document.querySelector('.dialog-background#dialog-<?= $dialog_id; ?>');
            let closeButton = dialog.querySelector('button.close');

            if (button) {
                button.addEventListener('click', (e) => {
                    // dont trigger if the dialog itself is clicked, or the background
                    if (e.target.closest('dialog') || e.target.closest('.dialog-background')) {
                        return;
                    }
                    dialog.showModal();
                });
            }

            if (scrollTrigger) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            dialog.showModal();
                            observer.unobserve(scrollTrigger); // Unobserve after triggering
                        }
                    });
                }, { threshold: 0.1 }); // Trigger when 10% of the element is visible

                observer.observe(scrollTrigger);
            }

            if (attentionTrigger) {
                let hasBeenShown = false;
                let attention = document.documentElement.addEventListener('mouseleave', () => {
                    if (!hasBeenShown) {
                        dialog.showModal();
                        hasBeenShown = true;
                    }
                });
            }

            if (closeButton) {
                closeButton.addEventListener('click', () => {
                    dialog.close();
                });
            }

            if (dialogBackground) {
                dialogBackground.addEventListener('click', () => {
                    dialog.close();
                });
            }
        })();
    </script>
<?php } ?>
