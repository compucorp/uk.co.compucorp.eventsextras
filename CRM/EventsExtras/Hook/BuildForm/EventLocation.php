<?php

use CRM_EventsExtras_SettingsManager as SettingsManager;

/**
 * Class for Event Location BuildForm Hook
 */
class CRM_EventsExtras_Hook_BuildForm_EventLocation extends CRM_EventsExtras_Hook_BuildForm_BaseEvent {

  /**
   * CRM_EventsExtras_Hook_BuildForm_EventLocation constructor.
   */
  public function __construct() {
    parent::__construct(SettingsManager::EVENT_LOCATION);
  }

  /**
   * Hides options on the Event Location page
   *
   * @param string $formName
   * @param CRM_Event_Form_ManageEvent_Location $form
   */
  public function handle($formName, &$form) {
    if (!$this->shouldHandle($formName, CRM_Event_Form_ManageEvent_Location::class)) {
      return;
    }
    $this->buildForm($formName, $form);
  }

  /**
   * Hides the map option, which newer CiviCRM versions have here and older ones on the Event Info page.
   *
   * The form keeps the value of the event. A new event already has the default
   * by now: CRM_EventsExtras_Hook_Pre_ManageEvent sets it when the event is created.
   *
   * @param string $formName
   * @param CRM_Event_Form_ManageEvent_Location $form
   */
  private function buildForm($formName, &$form) {
    $showIncludeMap = SettingsManager::SETTING_FIELDS['INCLUDE_MAP_LOCATION_EVENT'];
    $settingValues = SettingsManager::getSettingsValue([$showIncludeMap]);
    if ($settingValues[$showIncludeMap] == 0 && $form->elementExists('is_map')) {
      $this->hideFields(['is_map']);
    }
  }

}
