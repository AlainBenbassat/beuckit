<?php

require_once 'beuckit.civix.php';

use CRM_Beuckit_ExtensionUtil as E;

/**
 * Implements hook_civicrm_config().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_config/
 */
function beuckit_civicrm_config(&$config): void {
  _beuckit_civix_civicrm_config($config);
}

/**
 * Implements hook_civicrm_install().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_install
 */
function beuckit_civicrm_install(): void {
  _beuckit_civix_civicrm_install();
}

/**
 * Implements hook_civicrm_enable().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_enable
 */
function beuckit_civicrm_enable(): void {
  _beuckit_civix_civicrm_enable();
}
