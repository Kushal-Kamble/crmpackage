// Page load hote hi ek default row add karne ke liye
$(document).ready(function() {
    if ($('#contact_body').children().length == 0) {
        addContactRow();
    }
});

function addContactRow() {
    var tableBody = document.getElementById('contact_body');
    var row = tableBody.insertRow();

    row.innerHTML = `
        <td style="padding:5px;">
            <input type="text" name="contact_no[]" placeholder="Enter phone number" size="30">
        </td>
        <td style="padding:5px;">
            <button type="button" class="button" onclick="this.closest('tr').remove()" style="color:red; font-weight:bold;">X Delete</button>
        </td>
    `;
}