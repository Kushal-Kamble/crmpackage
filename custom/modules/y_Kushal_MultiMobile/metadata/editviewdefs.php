



<?php
$viewdefs['y_Kushal_MultiMobile']['EditView'] = array(
    'templateMeta' => array(
        'maxColumns' => '2',
        'widths' => array(
            0 => array('label' => '10', 'field' => '30'),
            1 => array('label' => '10', 'field' => '30'),
        ),
        'includes' => array(
            array('file' => 'custom/modules/y_Kushal_MultiMobile/line_items.js'),
        ),
        'useTabs' => false,
    ),
    'panels' => array(
        'default' => array(
            0 => array(
                0 => 'name',
                1 => 'assigned_user_name',
            ),
            1 => array(
                0 => array(
                    'name' => 'mobile_numbers_list_c',
                    'label' => 'Add Mobile Numbers',
                    'customCode' => '
                        <table border="0" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>Mobile Number</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="mobile_body"></tbody>
                        </table>
                        <br>
                        <button type="button" class="button" onclick="addMobileRow()">+ Add Mobile</button>
                    ',
                ),
            ),
            2 => array(
                0 => 'description',
            ),
        ),
    ),
);
