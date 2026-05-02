<script>
function openEditModal(id, title, assigned_to, due, status){
    document.getElementById("editModal").style.display = "block";

    document.getElementById("edit_task_id").value = id;
    document.getElementById("edit_title").value = title;
    document.getElementById("edit_due").value = due;
    document.getElementById("edit_status").value = status;

    // set selected employee
    document.getElementById("edit_assigned_to").value = assigned_to;
}

function closeEditModal(){
    document.getElementById("editModal").style.display = "none";
}

window.onclick = function(event){
    let modal = document.getElementById("editModal");
    if(event.target == modal){
        modal.style.display = "none";
    }
}
</script>