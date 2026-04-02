function addContactRow() {
    var tableBody = document.getElementById('contact_body');
    var row = tableBody.insertRow();
    
    row.innerHTML = `
        <td style="padding:5px;">
            <input type="text" name="contact_no[]" size="30" placeholder="Enter phone number...">
        </td>
        <td style="padding:5px;">
            <button type="button" class="button" onclick="this.parentElement.parentElement.remove()" style="color:red;">Delete</button>
        </td>
    `;
}