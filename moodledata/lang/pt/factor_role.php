<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for component 'factor_role', language 'pt', version '5.1'.
 *
 * @package     factor_role
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Papéis';
$string['privacy:metadata'] = 'O módulo Fator Papéis não armazena quaisquer dados pessoais.';
$string['settings:description'] = 'Selecione os papéis que devem utilizar fatores adicionais para a autenticação. Se este fator não estiver ativado, todas os papéis terão de utilizar um fator adicional.';
$string['settings:roles'] = 'Papéis não autorizados';
$string['settings:roles_help'] = 'Selecione os papéis que não passarão neste fator. Isso permite forçar estes papéis a usarem outros fatores para autenticação.';
$string['settings:shortdescription'] = 'Especifica quais os utilizadores que devem utilizar outros fatores para autenticação, com base no seu papel. Deve ser combinado com outros fatores.';
$string['summarycondition'] = 'não tem NENHUM destes papéis em nenhum contexto: {$a}';
