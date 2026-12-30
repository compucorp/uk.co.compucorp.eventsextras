<?php

use CRM_EventsExtras_Test_Fabricator_Event as EventFabricator;
use CRM_EventsExtras_Test_Fabricator_Setting as SettingFabricator;
use CRM_EventsExtras_SettingsManager as SettingsManager;
use Civi\Test\FormTrait;

require_once __DIR__ . '/../../../../BaseHeadlessTest.php';

/**
 * Class CRM_EventsExtras_Hook_BuildForm_EventLocationTest
 *
 * @group headless
 */
class CRM_EventsExtras_Hook_BuildForm_EventLocationTest extends BaseHeadlessTest {

  use FormTrait;

  const MAP_ROW = 'tr[class=crm-event-manage-location-form-block-is_map]';

  public function tearDown(): void {
    // The next form would take the values that this one submitted.
    $_GET = $_POST = $_REQUEST = [];
  }

  public function testMapIsShown() {
    $this->setMapSettings(1, 0);
    $this->buildLocationForm(EventFabricator::fabricate()['id']);

    $this->assertStringNotContainsString(self::MAP_ROW, $this->getScripts());
  }

  public function testMapIsHidden() {
    $this->setMapSettings(0, 0);
    $this->buildLocationForm(EventFabricator::fabricate()['id']);

    $this->assertStringContainsString("$('" . self::MAP_ROW . "').hide();", $this->getScripts());
  }

  /**
   * @dataProvider getMapDefaults
   */
  public function testNewEventGetsTheDefault($default) {
    $this->setMapSettings(0, $default);
    $form = $this->buildLocationForm(EventFabricator::fabricate()['id']);

    $this->assertSame($default, (int) $form->getElementValue('is_map'));
  }

  /**
   * @dataProvider getMapDefaults
   */
  public function testExistingEventKeepsItsMapChoice($default) {
    $this->setMapSettings(1, 0);
    $eventId = EventFabricator::fabricate(['is_map' => 1 - $default])['id'];
    $this->setMapSettings(0, $default);
    $form = $this->buildLocationForm($eventId);

    $this->assertSame(1 - $default, (int) $form->getElementValue('is_map'));

    $this->saveLocationForm($eventId, $form->getElementValue('is_map') ? ['is_map' => 1] : []);
    $this->assertEquals(1 - $default, civicrm_api3('Event', 'getvalue', ['id' => $eventId, 'return' => 'is_map']));
  }

  public static function getMapDefaults() {
    return ['no map' => [0], 'map' => [1]];
  }

  private function setMapSettings($show, $default) {
    SettingFabricator::fabricate([
      SettingsManager::SETTING_FIELDS['INCLUDE_MAP_LOCATION_EVENT'] => $show,
      SettingsManager::SETTING_FIELDS['INCLUDE_MAP_LOCATION_EVENT_DEFAULT'] => $default,
    ]);
  }

  /**
   * Builds the form of an event, which also calls the hook of this extension.
   */
  private function buildLocationForm($eventId) {
    $_GET['id'] = $_REQUEST['id'] = $eventId;
    CRM_Core_Region::instance('page-footer')->clear();
    $form = new CRM_Event_Form_ManageEvent_Location();
    $form->controller = new CRM_Core_Controller();
    $form->buildForm();
    if (!$form->elementExists('is_map')) {
      $this->markTestSkipped('This CiviCRM version has the map option on the Event Info page.');
    }

    return $form;
  }

  /**
   * Saves the form with what the browser sends, where a ticked box has a value and an empty one is left out.
   */
  private function saveLocationForm($eventId, array $values) {
    $this->getTestForm('CRM_Event_Form_ManageEvent_Location', $values + [
      'address' => [1 => ['street_address' => '1 Sample Road']],
      'email' => [1 => ['email' => '']],
      'phone' => [1 => ['phone' => '']],
    ], ['id' => $eventId])->processForm();
  }

  private function getScripts() {
    return implode("\n", array_column(CRM_Core_Region::instance('page-footer')->getAll(), 'script'));
  }

}
