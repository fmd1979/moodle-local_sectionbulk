<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * English strings for local_sectionbulk.
 *
 * @package    local_sectionbulk
 * @copyright  2026 SiteEcuador - Msg. Franklin Moya
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Bulk sections, quizzes and lessons manager';
$string['sectionbulk:manage'] = 'Manage sections and quizzes in bulk';
$string['intro'] = 'Preview and apply bulk changes to course sections, quizzes and Lesson activities. A preview is always required before changes can be applied.';
$string['credits'] = 'Developed by SiteEcuador · Msg. Franklin Moya';
$string['scope'] = 'Scope';
$string['scope_course'] = 'Specific course IDs';
$string['scope_category'] = 'Course category';
$string['courseids'] = 'Course IDs';
$string['courseids_help'] = 'One or more course IDs separated by commas, for example: 12,15,18.';
$string['categoryid'] = 'Category';
$string['recursive'] = 'Include subcategories';
$string['sectiontarget'] = 'Section target';
$string['sectionmode'] = 'Find section by';
$string['sectionmode_all'] = 'All regular sections (except section 0)';
$string['sectionmode_number'] = 'One section number';
$string['sectionmode_numbers'] = 'Multiple section numbers / ranges';
$string['sectionmode_name'] = 'Exact section name';
$string['sectionnumber'] = 'Section number';
$string['sectionnumbers'] = 'Section numbers';
$string['sectionnumbers_help'] = 'Enter comma-separated section numbers and/or ranges, for example: 1,2,4-7,10.';
$string['sectionname'] = 'Section name';
$string['allmatches'] = 'Process all matching sections when a course has duplicate section names';
$string['operation'] = 'Operation';
$string['op_date_from_set'] = 'Section — add/update Date from';
$string['op_date_until_set'] = 'Section — add/update Date until';
$string['op_date_range_set'] = 'Section — add/update Date from + Date until';
$string['op_date_from_remove'] = 'Section — remove Date from';
$string['op_date_until_remove'] = 'Section — remove Date until';
$string['op_date_all_remove'] = 'Section — remove all date restrictions';
$string['op_profile_set'] = 'Section — add/update user profile field restriction';
$string['op_completion_remove'] = 'Section — remove Activity completion restrictions';
$string['op_section_create'] = 'Section — create a new section';
$string['op_quiz_open_set'] = 'Quiz — set Open the quiz';
$string['op_quiz_close_set'] = 'Quiz — set Close the quiz';
$string['op_quiz_range_set'] = 'Quiz — set Open + Close';
$string['op_quiz_open_remove'] = 'Quiz — remove Open the quiz';
$string['op_quiz_close_remove'] = 'Quiz — remove Close the quiz';
$string['op_quiz_dates_remove'] = 'Quiz — remove Open + Close';
$string['op_quiz_attempts_set'] = 'Quiz — set allowed attempts';
$string['op_quiz_grademethod_set'] = 'Quiz — set grading method';
$string['op_quiz_highest_multiattempt'] = 'Quiz — use Highest grade when 2+ attempts are allowed';
$string['op_lesson_timelimit_set'] = 'Lesson — set Time limit (only when disabled by default)';
$string['fromdate'] = 'Date from';
$string['untildate'] = 'Date until';
$string['profilefield'] = 'Custom profile field';
$string['profileoperator'] = 'Profile operator';
$string['profilevalue'] = 'Profile value';
$string['showcondition'] = 'Show the restriction information when unavailable';
$string['newsectionname'] = 'New section name';
$string['newsectionsummary'] = 'New section summary';
$string['newsectionposition'] = 'Position';
$string['newsectionposition_help'] = 'Use 0 to add the section at the end. Use 1 or greater to insert it at that section number.';
$string['newsectionvisible'] = 'New section visible';
$string['allowduplicates'] = 'Allow creating a section with a duplicate name';
$string['quiztarget'] = 'Quiz target';
$string['quiztargetmode'] = 'Find quizzes by';
$string['quiztarget_all'] = 'All quizzes in the selected courses';
$string['quiztarget_name'] = 'Exact quiz name';
$string['quiztarget_idnumber'] = 'Activity ID number';
$string['quizname'] = 'Exact quiz name';
$string['quizidnumber'] = 'Quiz activity ID number';
$string['quizsectionnumber'] = 'Optional section number filter';
$string['quizsectionnumber_help'] = 'Leave empty to search all sections in each course. Enter a section number to limit quiz matching to that section.';
$string['quizallmatches'] = 'Process all matching quizzes if a course contains more than one match';
$string['quizopen'] = 'Open the quiz';
$string['quizclose'] = 'Close the quiz';
$string['quizattempts'] = 'Allowed attempts';
$string['quizattempts_help'] = 'Use 0 for unlimited attempts, 1 for one attempt, 2 for two attempts, and so on.';
$string['quizgrademethod'] = 'Grading method';
$string['quizgrademethod_highest'] = 'Highest grade';
$string['quizgrademethod_average'] = 'Average grade';
$string['quizgrademethod_first'] = 'First attempt';
$string['quizgrademethod_last'] = 'Last attempt';
$string['quizincludeunlimited'] = 'Treat unlimited attempts as multiple attempts';
$string['quizregrade'] = 'Recalculate final quiz grades and update the gradebook after changing the grading method';
$string['lessontarget'] = 'Lesson target';
$string['lessontargetmode'] = 'Find Lesson activities by';
$string['lessontarget_all'] = 'All Lesson activities in the selected courses';
$string['lessontarget_name'] = 'Exact Lesson name';
$string['lessontarget_idnumber'] = 'Activity ID number';
$string['lessonname'] = 'Exact Lesson name';
$string['lessonidnumber'] = 'Lesson activity ID number';
$string['lessonsectionnumber'] = 'Optional section number filter';
$string['lessonsectionnumber_help'] = 'Leave empty to search all sections. Enter a section number to limit Lesson matching to that section.';
$string['lessonallmatches'] = 'Process all matching Lesson activities if a course contains more than one match';
$string['lessontimelimit'] = 'Lesson time limit';
$string['lessontimelimit_help'] = 'Enter the time limit to apply. Moodle stores Lesson time limits in seconds; this duration control lets you choose seconds, minutes, hours, days or weeks.';
$string['lessonoverwriteexisting'] = 'Overwrite existing Lesson time limits';
$string['lessonoverwriteexisting_help'] = 'By default, Lesson activities that already have a time limit are reported in Preview and are not changed. Enable this only when you explicitly want to replace existing time limits.';
$string['preview'] = 'Preview';
$string['applychanges'] = 'Apply changes';
$string['cancel'] = 'Cancel';
$string['previewtitle'] = 'Preview';
$string['resulttitle'] = 'Result';
$string['course'] = 'Course';
$string['target'] = 'Target';
$string['section'] = 'Section';
$string['status'] = 'Status';
$string['details'] = 'Details';
$string['changed'] = 'Change required';
$string['unchanged'] = 'No change';
$string['skipped'] = 'Skipped';
$string['error'] = 'Error';
$string['applied'] = 'Applied';
$string['confirmation'] = 'Review the preview carefully. The next button will apply these changes to Moodle.';
$string['nothingtoapply'] = 'There are no changes to apply.';
$string['invalidpreview'] = 'The preview has expired or is invalid. Generate it again.';
$string['coursesfound'] = 'Courses found: {$a}';
$string['changesfound'] = 'Proposed changes: {$a}';
$string['changesapplied'] = 'Changes applied: {$a}';
$string['dryrunnote'] = 'Preview mode does not write any changes to the database.';
$string['profile_contains'] = 'contains';
$string['profile_doesnotcontain'] = 'does not contain';
$string['profile_isequalto'] = 'is equal to';
$string['profile_startswith'] = 'starts with';
$string['profile_endswith'] = 'ends with';
$string['profile_isempty'] = 'is empty';
$string['profile_isnotempty'] = 'is not empty';
$string['validation_courseids'] = 'Enter at least one valid course ID.';
$string['validation_category'] = 'Select a category.';
$string['validation_sectionnumber'] = 'Enter a valid section number.';
$string['validation_sectionnumbers'] = 'Enter valid section numbers separated by commas and/or ranges, for example: 1,2,4-7.';
$string['validation_sectionname'] = 'Enter the exact section name.';
$string['validation_profilefield'] = 'Select a custom profile field.';
$string['validation_profilevalue'] = 'Enter a value for this operator.';
$string['validation_daterange'] = 'Date from must be earlier than Date until.';
$string['validation_newsectionname'] = 'Enter the new section name.';
$string['validation_quizname'] = 'Enter the exact quiz name.';
$string['validation_quizidnumber'] = 'Enter the quiz activity ID number.';
$string['validation_quizsectionnumber'] = 'Enter a valid section number or leave the field empty.';
$string['validation_quizrange'] = 'Open the quiz must be earlier than Close the quiz.';
$string['validation_quizattempts'] = 'Allowed attempts must be 0 or greater.';
$string['validation_lessonname'] = 'Enter the exact Lesson name.';
$string['validation_lessonidnumber'] = 'Enter the Lesson activity ID number.';
$string['validation_lessonsectionnumber'] = 'Enter a valid section number or leave the field empty.';
$string['validation_lessontimelimit'] = 'The Lesson time limit must be greater than zero.';
$string['eventbulkchangeapplied'] = 'Bulk section, quiz and lesson changes applied';
$string['eventdescription'] = 'The user with id {$a} applied bulk course changes using the Bulk sections, quizzes and lessons manager.';
$string['detail_sectionnotfound'] = 'The target section was not found in this course.';
$string['detail_duplicate'] = '{$a} matching sections were found; skipped for safety.';
$string['detail_formatnosections'] = 'Course format {$a} does not use sections.';
$string['detail_sectionexists'] = 'A section with this name already exists.';
$string['detail_sectioncreate'] = 'A new section would be created at position {$a} (0 means at the end).';
$string['detail_sectioncreated'] = 'New section created.';
$string['detail_datefromset'] = 'Date from will be added or updated; all other restrictions are preserved.';
$string['detail_dateuntilset'] = 'Date until will be added or updated; all other restrictions are preserved.';
$string['detail_daterangeset'] = 'Date from and Date until will be added or updated; all other restrictions are preserved.';
$string['detail_alreadyconfigured'] = 'The requested value is already configured.';
$string['detail_removedcount'] = '{$a} matching date restriction(s) will be removed; all other restrictions are preserved.';
$string['detail_removedcompletion'] = '{$a} Activity completion restriction(s) will be removed; all other restrictions are preserved.';
$string['detail_nothingfound'] = 'No matching restriction was found.';
$string['detail_profileset'] = 'The user profile field restriction will be added or updated; all other restrictions are preserved.';
$string['detail_quiznotfound'] = 'No quiz matched the selected target in this course.';
$string['detail_quizduplicate'] = '{$a} matching quizzes were found; skipped for safety. Enable processing of all matches if intended.';
$string['detail_quizopenset'] = 'Open the quiz will be updated.';
$string['detail_quizcloseset'] = 'Close the quiz will be updated.';
$string['detail_quizrangeset'] = 'Open the quiz and Close the quiz will be updated.';
$string['detail_quizopenremoved'] = 'Open the quiz will be removed.';
$string['detail_quizcloseremoved'] = 'Close the quiz will be removed.';
$string['detail_quizdatesremoved'] = 'Open the quiz and Close the quiz will be removed.';
$string['detail_quizattemptsset'] = 'Allowed attempts will be set to {$a} (0 means unlimited).';
$string['detail_quizgrademethodset'] = 'The quiz grading method will be changed to {$a}.';
$string['detail_quizhighestset'] = 'The grading method will be changed to Highest grade.';
$string['detail_quiznotmultiattempt'] = 'This quiz does not meet the 2+ attempts criterion.';
$string['detail_quizinvalidrange'] = 'The resulting Open the quiz date must be earlier than Close the quiz.';
$string['quizlabel'] = 'Quiz: {$a->quiz} · {$a->section}';
$string['detail_lessonnotfound'] = 'No Lesson activity matched the selected target in this course.';
$string['detail_lessonduplicate'] = '{$a} matching Lesson activities were found; skipped for safety. Enable processing of all matches if intended.';
$string['detail_lessoninvalidlimit'] = 'The requested Lesson time limit must be greater than zero.';
$string['detail_lessonofflineenabled'] = 'Skipped: offline Lesson attempts are enabled, which Moodle does not allow together with a time limit.';
$string['detail_lessonexistinglimit'] = 'Time limit already active: {$a}. Not changed because overwrite was not requested.';
$string['detail_lessonalreadylimit'] = 'The Lesson already has the requested time limit: {$a}.';
$string['detail_lessonoverwrite'] = 'Existing Lesson time limit will be changed from {$a->old} to {$a->new}.';
$string['detail_lessonset'] = 'Lesson time limit will be enabled and set to {$a}.';
$string['detail_lessonoverrides'] = '{$a} user/group time-limit override(s) exist and will not be modified.';
$string['lessonlabel'] = 'Lesson: {$a->lesson} · {$a->section}';
$string['detail_unknownoperation'] = 'Unknown operation.';
$string['error_invalidavailability'] = 'Availability contains invalid JSON: {$a}';
$string['error_encodeavailability'] = 'Could not generate availability JSON.';
$string['privacy:metadata'] = 'The Bulk sections and quizzes manager does not store personal data.';
$string['op_quiz_timelimit_set'] = 'Quiz — set Time limit (only if disabled by default)';
$string['quiztimelimit'] = 'Time limit';
$string['quizoverwriteexisting'] = 'Overwrite existing quiz time limits';
$string['quiztimelimitnotice'] = 'Existing limits are preserved unless overwrite is selected. Forced submission uses saved answers only and may affect grades. The new time limit counts from the original attempt start. User/group overrides are retained. Run outside exam hours.';
$string['validation_quiztimelimit'] = 'Enter a positive time limit within the supported range.';
$string['quiztimelimitdisabled'] = 'Disabled';
$string['detail_quiztimelimitexisting'] = 'Time limit already enabled: {$a}. No change.';
$string['detail_quiztimelimitactive'] = 'Skipped: {$a} student attempts are in progress or overdue.';
$string['detail_quiztimelimitchange'] = 'Time limit: {$a->old} → {$a->new}.';
$string['detail_quiztimelimitoverrides'] = '{$a} user/group time-limit override(s) retained.';
$string['detail_quiztimelimitconcurrent'] = 'Skipped: time limit changed concurrently; generate a new preview.';
$string['quizactivepolicy'] = 'Active student attempts';
$string['quizactive_skip'] = 'Skip quizzes with active attempts';
$string['quizactive_apply'] = 'Apply time limit without forced submission';
$string['quizactive_finish'] = 'Submit active and overdue attempts and apply limit';
$string['validation_quizactivepolicy'] = 'Choose a valid active-attempt policy.';
$string['detail_quizactiveapply'] = '{$a} active/overdue attempts will be subject to the new timing; Moodle may expire or submit them.';
$string['detail_quizactivefinish'] = 'WARNING: {$a} active/overdue attempts will be submitted with saved responses.';
$string['detail_quizactivefinished'] = '{$a} attempts submitted.';
$string['detail_quizactivechanged'] = 'Skipped: attempt list or time limit changed since preview. Generate a new preview.';
$string['detail_quizactivepermission'] = 'Skipped: insufficient permission to manage this quiz or submit attempts.';
