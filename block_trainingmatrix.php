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
 * block_trainingmatrix file.
 *
 * @package    block_trainingmatrix
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/local/trainingmatrix/lib.php');

class block_trainingmatrix extends block_base {
    public function init() {
        $this->title = get_string('pluginname', 'block_trainingmatrix');
    }

    public function get_content() {
        global $USER, $DB, $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        if (!isloggedin() || isguestuser()) {
            return $this->content;
        }

        // The aggregate service includes enrolments without requiring a Matrix position.
        // Keep the existing compliance presentation for installations without the service.
        if (class_exists('\\local_trainingmatrix\\learner_training')) {
            if (has_capability('local/trainingmatrix:view', context_system::instance())) {
                $this->content->text = \local_trainingmatrix\output\learner_view::block(
                    \local_trainingmatrix\learner_training::get()
                );
            }
            return $this->content;
        }

        $compliance = local_trainingmatrix_get_staff_compliance($USER->id);

        if (!$compliance) {
            $this->content->text = $this->render_not_assigned();
            return $this->content;
        }

        $this->content->text = $this->render_progress($compliance);
        return $this->content;
    }

    private function render_not_assigned() {
        return '
        <div class="tm-block-empty">
            <i class="fa fa-user-slash"></i>
            <p>You are not assigned to a position.</p>
        </div>
        <style>
            .tm-block-empty {
                text-align: center;
                padding: 1.5rem 1rem;
                color: hsl(217 8% 45%);
            }
            .tm-block-empty i {
                font-size: 2rem;
                margin-bottom: 0.75rem;
                opacity: 0.5;
            }
            .tm-block-empty p {
                margin: 0;
                font-size: 0.875rem;
            }
        </style>';
    }

    private function render_progress($compliance) {
        $stats = $compliance['stats'];
        $position = $compliance['position'];
        $compRate = $stats['compliance_rate'];
        
        $circumference = 2 * 3.14159 * 40;
        $offset = $circumference - ($compRate / 100 * $circumference);
        $color = $compRate >= 100 ? 'hsl(142 76% 36%)' : ($compRate >= 70 ? 'hsl(38 92% 50%)' : 'hsl(0 84% 60%)');
        
        $statusText = 'In Progress';
        $statusClass = 'in-progress';
        if ($stats['expired'] > 0) {
            $statusText = 'Non-Compliant';
            $statusClass = 'danger';
        } else if ($compRate >= 100) {
            $statusText = 'Compliant';
            $statusClass = 'success';
        } else if ($stats['expiring_soon'] > 0) {
            $statusText = 'Action Required';
            $statusClass = 'warning';
        }
        
        $urgentItems = '';
        $now = time();
        
        foreach ($compliance['competencies'] as $comp) {
            if ($comp->status === 'expired') {
                $urgentItems .= '
                <div class="tm-urgent-item danger">
                    <i class="fa fa-times-circle"></i>
                    <span>' . s($comp->name) . ' - Expired</span>
                </div>';
            } else if ($comp->status === 'expiring_soon' && $comp->completion && $comp->completion->expirydate) {
                $days = ceil(($comp->completion->expirydate - $now) / 86400);
                $urgentItems .= '
                <div class="tm-urgent-item warning">
                    <i class="fa fa-exclamation-triangle"></i>
                    <span>' . s($comp->name) . ' - ' . $days . ' days</span>
                </div>';
            } else if ($comp->status === 'not_started') {
                $urgentItems .= '
                <div class="tm-urgent-item info">
                    <i class="fa fa-play-circle"></i>
                    <span>' . s($comp->name) . ' - Not started</span>
                </div>';
            }
        }
        
        $viewUrl = new moodle_url('/local/trainingmatrix/index.php', ['tab' => 'dashboard']);

        $html = '
        <style>
            .tm-block {
                font-family: "Inter", system-ui, -apple-system, sans-serif;
                -webkit-font-smoothing: antialiased;
            }
            .tm-block-header {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
            }
            .tm-ring-container {
                position: relative;
                width: 80px;
                height: 80px;
                flex-shrink: 0;
            }
            .tm-ring-container svg {
                transform: rotate(-90deg);
            }
            .tm-ring-container circle {
                fill: none;
                stroke-width: 7;
            }
            .tm-ring-container .bg {
                stroke: hsl(0 0% 89%);
            }
            .tm-ring-container .progress {
                stroke: ' . $color . ';
                stroke-linecap: round;
                transition: stroke-dashoffset 0.4s ease;
            }
            .tm-ring-value {
                position: absolute;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.125rem;
                font-weight: 700;
                color: hsl(0 0% 9%);
            }
            .tm-header-info h4 {
                margin: 0 0 0.25rem;
                font-size: 0.875rem;
                font-weight: 600;
                color: hsl(0 0% 9%);
            }
            .tm-position {
                font-size: 0.75rem;
                color: hsl(217 8% 45%);
                margin-bottom: 0.5rem;
            }
            .tm-status {
                display: inline-block;
                padding: 0.25rem 0.5rem;
                border-radius: 0.375rem;
                font-size: 0.6875rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.03em;
            }
            .tm-status.success { background: hsl(142 76% 95%); color: hsl(142 76% 36%); }
            .tm-status.warning { background: hsl(38 92% 95%); color: hsl(38 92% 40%); }
            .tm-status.danger { background: hsl(0 84% 95%); color: hsl(0 84% 50%); }
            .tm-status.in-progress { background: hsl(217 91% 95%); color: hsl(217 91% 50%); }
            .tm-stats-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 0.5rem;
                margin-bottom: 1rem;
                text-align: center;
            }
            .tm-stat-mini {
                padding: 0.5rem 0.25rem;
                background: hsl(0 0% 98%);
                border-radius: 0.375rem;
                border: 1px solid hsl(0 0% 93%);
            }
            .tm-stat-mini .value {
                font-size: 1.125rem;
                font-weight: 700;
                color: hsl(0 0% 9%);
            }
            .tm-stat-mini .label {
                font-size: 0.625rem;
                color: hsl(217 8% 45%);
                text-transform: uppercase;
                letter-spacing: 0.03em;
            }
            .tm-stat-mini.success .value { color: hsl(142 76% 36%); }
            .tm-stat-mini.warning .value { color: hsl(38 92% 40%); }
            .tm-stat-mini.danger .value { color: hsl(0 84% 50%); }
            .tm-urgent-section {
                margin-bottom: 1rem;
            }
            .tm-urgent-title {
                font-size: 0.75rem;
                font-weight: 600;
                color: hsl(0 0% 20%);
                margin-bottom: 0.5rem;
            }
            .tm-urgent-item {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.5rem 0.75rem;
                border-radius: 0.375rem;
                margin-bottom: 0.375rem;
                font-size: 0.75rem;
            }
            .tm-urgent-item.danger { background: hsl(0 84% 95%); color: hsl(0 84% 45%); }
            .tm-urgent-item.warning { background: hsl(38 92% 95%); color: hsl(38 92% 35%); }
            .tm-urgent-item.info { background: hsl(217 91% 95%); color: hsl(217 91% 45%); }
            .tm-view-all {
                display: block;
                text-align: center;
                padding: 0.625rem;
                background: hsl(217 91% 60%);
                color: hsl(0 0% 98%) !important;
                border-radius: 0.375rem;
                font-size: 0.8125rem;
                font-weight: 500;
                text-decoration: none;
                transition: background 150ms ease;
            }
            .tm-view-all:hover {
                background: hsl(217 91% 55%);
            }
        </style>
        <div class="tm-block">
            <div class="tm-block-header">
                <div class="tm-ring-container">
                    <svg width="80" height="80" viewBox="0 0 100 100">
                        <circle class="bg" cx="50" cy="50" r="40"/>
                        <circle class="progress" cx="50" cy="50" r="40" 
                            stroke-dasharray="' . $circumference . '" stroke-dashoffset="' . $offset . '"/>
                    </svg>
                    <div class="tm-ring-value">' . $compRate . '%</div>
                </div>
                <div class="tm-header-info">
                    <h4>Training Compliance</h4>
                    <div class="tm-position">' . s($position->name) . '</div>
                    <span class="tm-status ' . $statusClass . '">' . $statusText . '</span>
                </div>
            </div>
            
            <div class="tm-stats-row">
                <div class="tm-stat-mini">
                    <div class="value">' . $stats['total'] . '</div>
                    <div class="label">Required</div>
                </div>
                <div class="tm-stat-mini success">
                    <div class="value">' . $stats['completed'] . '</div>
                    <div class="label">Done</div>
                </div>
                <div class="tm-stat-mini warning">
                    <div class="value">' . $stats['expiring_soon'] . '</div>
                    <div class="label">Expiring</div>
                </div>
                <div class="tm-stat-mini danger">
                    <div class="value">' . $stats['expired'] . '</div>
                    <div class="label">Expired</div>
                </div>
            </div>';
            
        if ($urgentItems) {
            $html .= '
            <div class="tm-urgent-section">
                <div class="tm-urgent-title">Action Required</div>
                ' . $urgentItems . '
            </div>';
        }
        
        $html .= '
            <a href="' . $viewUrl->out() . '" class="tm-view-all">
                View Full AI Training Matrix
            </a>
        </div>';
        
        return $html;
    }

    public function applicable_formats() {
        return [
            'all' => false,
            'site' => true,
            'site-index' => true,
            'my' => true,
            'course-view' => true,
        ];
    }

    public function instance_allow_multiple() {
        return false;
    }

    public function has_config() {
        return false;
    }
}
