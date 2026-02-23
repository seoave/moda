<?php

namespace WP_Moda\Admin;

use WP_Moda\Interfaces\BootableInterface;

/**
 * Class AdminMenu
 * Handles the registration and routing of the plugin's admin pages.
 */
class AdminMenu implements BootableInterface
{
    /**
     * The unique slug for the admin menu page.
     */
    private const MENU_SLUG = 'moda-database';

    /**
     * Hooks the menu registration into WordPress.
     */
    public function boot(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
    }

    /**
     * Registers the main menu page.
     */
    public function addMenuPage(): void
    {
        add_menu_page(
            __('Moda Database', 'moda'),
            __('Moda Database', 'moda'),
            'manage_options',
            self::MENU_SLUG,
            [$this, 'routePageRequest'],
            'dashicons-groups',
            20
        );
    }

    /**
     * Page Controller: Routes the request to the appropriate render method.
     */
    public function routePageRequest(): void
    {
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';
        $stylistId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        // Route to the specific view
        switch ($action) {
            case 'view':
                if ($stylistId > 0) {
                    $this->renderDetails($stylistId);
                } else {
                    $this->renderList();
                }
                break;

            case 'list':
            default:
                $this->renderList();
                break;
        }
    }

    /**
     * Renders the details for a specific stylist.
     *
     * @param int $id The ID of the stylist to display.
     */
    private function renderDetails(int $id): void
    {
        $listUrl = admin_url('admin.php?page=' . self::MENU_SLUG);
        ?>
        <div class="wrap">
            <h1>
                <?php echo esc_html__('Stylist Details', 'moda') . ' #' . esc_html($id); ?>
            </h1>

            <p>
                <a href="<?php echo esc_url($listUrl); ?>">
                    &laquo; <?php echo esc_html__('Back to Stylists List', 'moda'); ?>
                </a>
            </p>

            <h2><?php echo esc_html__('Stylist info', 'moda'); ?></h2>
            <p><?php echo esc_html__('Full name', 'moda'); ?>: <?php echo esc_html($id); ?></p>
            <p><?php echo esc_html__('Email', 'moda'); ?>: <?php echo esc_html($id); ?></p>
            <p><?php echo esc_html__('Phone', 'moda'); ?> : <?php echo esc_html($id); ?></p>
            <p><?php echo esc_html__('Instagram', 'moda'); ?> : <?php echo esc_html($id); ?></p>
            <p><?php echo esc_html__('Website', 'moda'); ?>: <?php echo esc_html($id); ?></p>
            <p><?php echo esc_html__('Created at', 'moda'); ?>: <?php echo esc_html($id); ?></p>
            <p><?php echo esc_html__('Updated at', 'moda'); ?>: <?php echo esc_html($id); ?></p>

            <h2><?php echo esc_html__('Stylist Reps', 'moda'); ?></h2>
            <div class="moda-stylist-reps">
                <div class="moda-stylist-reps__list">
                    <div class="moda-stylist-reps__item">
                        <p><?php echo esc_html__('Rep name', 'moda'); ?></p>
                        <p><?php echo esc_html__('Company', 'moda'); ?></p>
                        <p><?php echo esc_html__('Rep email', 'moda'); ?></p>
                        <p><?php echo esc_html__('Rep phone', 'moda'); ?></p>
                        <p><?php echo esc_html__('Territory', 'moda'); ?></p>
                        <p><?php echo esc_html__('Created at', 'moda'); ?></p>
                        <p><?php echo esc_html__('Updated at', 'moda'); ?></p>
                        <button><?php echo esc_html__('Remove Rep', 'moda'); ?></button>
                    </div>
                </div>
                <div class="moda-stylist-reps__actions">
                    <form>
                        <input type="text" name="rep_name" placeholder="<?php echo esc_attr__('Add rep name', 'moda'); ?>">
                        <input type="text" name="rep_company" placeholder="<?php echo esc_attr__('Add rep company', 'moda'); ?>">
                        <input type="text" name="rep_email" placeholder="<?php echo esc_attr__('Add rep email', 'moda'); ?>">
                        <input type="text" name="rep_phone" placeholder="<?php echo esc_attr__('Add rep phone', 'moda'); ?>">
                        <input type="text" name="territory" placeholder="<?php echo esc_attr__('Add territory', 'moda'); ?>">
                    </form>
                    <button><?php echo esc_html__('Add Rep', 'moda'); ?></button>
                </div>
            </div>


            <h2><?php echo esc_html__('Celebrities worked with', 'moda'); ?></h2>

        </div>
        <?php
    }

    /**
     * Renders the list of stylists.
     */
    private function renderList(): void
    {
        $detailsUrl = admin_url('admin.php?page=' . self::MENU_SLUG . '&action=view&id=1');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Stylists List', 'moda'); ?></h1>

            <div class="moda-actions">
                <div class="moda-actions__search">
                    <input type="text" placeholder="Search stylists by name...">
                </div>
                <div class="moda-actions__sort">
                    <select name="sort" id="sort">
                        <option value="name">Name</option>
                        <option value="updated">Updated at</option>
                    </select>
                </div>
                <div class="moda-actions__filter">
                    <select name="filter" id="filter">
                        <option value="all">All</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <p>
                <a href="<?php echo esc_url($detailsUrl); ?>">View Stylist #1</a>
            </p>
        </div>
        <?php
    }
}
