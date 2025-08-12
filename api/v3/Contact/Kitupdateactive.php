<?php
use CRM_Beuckit_ExtensionUtil as E;

function _civicrm_api3_contact_Kitupdateactive_spec(&$spec) {
}

function civicrm_api3_contact_Kitupdateactive($params) {
  try {
    $results = \Civi\Api4\Contact::update(FALSE)
      ->addValue('HUB_Sync_Information.KIT_Active', 1)
      ->addWhere('contact_type', '=', 'Individual')
      ->addWhere('is_deleted', '=', 0)
      ->addWhere('HUB_Sync_Information.hub_id', '>=', 1)
      ->addWhere('HUB_Sync_Information.deleted_in_hub', '=', 0)
      ->addWhere('HUB_Sync_Information.KIT_Active', '=', 0)
      ->execute();

    $msg = 'Updated ' . $results->count() . ' contacts(s)';
    return civicrm_api3_create_success($msg, $params, 'Contact', 'Kitupdateactive');
  }
  catch (Exception $e) {
    throw new CRM_Core_Exception('Error update Kit Active field: ' . $e->getMessages(), 999);
  }
}
