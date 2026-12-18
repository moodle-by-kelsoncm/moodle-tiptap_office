@editor @editor_tiptap @tiptap @tiptap_office @javascript
Feature: Import from Word button in the TipTap editor
  In order to reuse documents written in Word
  As a teacher
  I need the Import from Word button in the TipTap editor

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "users" exist:
      | username | firstname | lastname |
      | teacher1 | Teacher   | One      |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
    And the following "activities" exist:
      | activity | name  | course | idnumber | contentformat | introformat |
      | page     | Page1 | C1     | page1    | 1             | 1           |
    And the following config values are set as admin:
      | texteditors | tiptap,tiny,textarea |

  Scenario: A teacher with the capability sees the button
    When I am on the "Page1" "page activity editing" page logged in as "teacher1"
    Then ".editor_tiptap .kt-toolbar" "css_element" should exist
    And "Import from Word (.docx)" "button" should exist

  Scenario: The button is not shown without the capability
    Given the following "permission overrides" exist:
      | capability        | permission | role           | contextlevel | reference |
      | tiptap/office:use | Prohibit   | editingteacher | Course       | C1        |
    When I am on the "Page1" "page activity editing" page logged in as "teacher1"
    Then ".editor_tiptap .kt-toolbar" "css_element" should exist
    And "Import from Word (.docx)" "button" should not exist

  Scenario: The button is not shown when the plugin is disabled
    Given the following config values are set as admin:
      | disabled | 1 | tiptap_office |
    When I am on the "Page1" "page activity editing" page logged in as "teacher1"
    Then ".editor_tiptap .kt-toolbar" "css_element" should exist
    And "Import from Word (.docx)" "button" should not exist
