<?php
$module_name = 'cp_MultiContacts';
$viewdefs [$module_name] = array (
  'EditView' => array (
    'templateMeta' => array (
      'maxColumns' => '2',
      'widths' => array (
        0 => array ('label' => '10', 'field' => '30'),
        1 => array ('label' => '10', 'field' => '30'),
      ),
      // ✅ JS File Include (Path Correct kiya hai)
      'includes' => array (
        array('file' => 'custom/modules/cp_MultiContacts/line_items.js'),
      ),
      'useTabs' => false,
    ),
    'panels' => array (
      'default' => array (
        0 => array (
          0 => 'name',
          1 => 'assigned_user_name',
        ),
        1 => array (
          0 => 'description',
        ),
        // 🚀 Custom UI for Multiple Numbers
        2 => array (
          0 => array (
            'customCode' => '
              <table id="contact_line_items" style="width:100%; border-spacing: 5px;">
                <thead>
                  <tr>
                    <th align="left">Phone Numbers</th>
                    <th align="left">Action</th>
                  </tr>
                </thead>
                <tbody id="contact_body">
                  </tbody>
              </table>
              <br>
              <button type="button" class="button" onclick="addContactRow()" style="background-color: #2b5d8d; color: white;">+ Add Number</button>
            ',
          ),
          1 => '',
        ),
        // ✅ Ye stored field hai jahan data save hoga
        3 => array (
          0 => array (
            'name' => 'contact_numbers_list_c',
            'label' => 'Stored Numbers List',
          ),
        ),
      ),
    ),
  ),
);