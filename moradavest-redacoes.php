<?php
/**
 * Plugin Name: MoradaVest Redações
 * Description: Sistema de correção de redações ENEM com turmas, alunos, temas, upload, editor visual de marcações, matriz ENEM e relatório do estudante.
 * Version: 2.1.0
 * Author: Marcelo Martins Alves
 * Text Domain: moradavest-redacoes
 */

if (!defined('ABSPATH')) exit;

define('MV_REDACOES_VERSION', '2.1.0');
define('MV_REDACOES_FILE', __FILE__);
define('MV_REDACOES_PATH', plugin_dir_path(__FILE__));
define('MV_REDACOES_URL', plugin_dir_url(__FILE__));

require_once MV_REDACOES_PATH . 'includes/class-mv-activator.php';
require_once MV_REDACOES_PATH . 'includes/class-mv-admin.php';

register_activation_hook(__FILE__, ['MV_Redacoes_Activator', 'activate']);

add_action('plugins_loaded', function () {
    if (is_admin()) new MV_Redacoes_Admin();
});
