document.addEventListener("DOMContentLoaded", () => {
  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function formatDate(dateString) {
        const date = new Date(dateString);
        const day = date.getDate();
        const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", 
                            "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        const month = monthNames[date.getMonth()];
        const year = date.getFullYear();
        return `${day} ${month} ${year}`;
    }


    document.querySelectorAll(".new-task-card-todo, .new-task-card-work, .new-task-card-done")
    .forEach(card => card.style.display = "none");

    document.querySelectorAll(".new-task-todo, .new-task-work, .new-task-done").forEach(button => {
      button.addEventListener("click", function() {
        const columnType = this.classList.contains("new-task-todo")
          ? ".new-task-card-todo"
          : this.classList.contains("new-task-work")
          ? ".new-task-card-work"
          : ".new-task-card-done";

        const card = document.querySelector(columnType);
        card.style.display = "block"; // show input box
        card.querySelector(".new-task-input").focus();
      });
    });

    document.querySelectorAll(".cancel-task-btn").forEach(button => {
      button.addEventListener("click", function() {
        const parent = this.closest(".new-task-card-todo, .new-task-card-work, .new-task-card-done");
        parent.style.display = "none";
        parent.querySelector(".new-task-input").value = ""; 
      });
    });

    function fetchTask(){
        fetch(`/todos`)
        .then(res => res.json())
        .then(tasks => {
            const todoTaskList = document.querySelector(`.task-list`);
            const workTaskList = document.querySelector(`.work-task-list`);
            const doneList = document.querySelector(`.done-task-list`);

            if(!todoTaskList) return;

            todoTaskList.innerHTML = ""; 
            workTaskList.innerHTML = ""; 
            doneList.innerHTML = ""; 

            tasks.data.forEach(task => {
                const html = `
                    <div class="todo-card d-flex align-items-start mt-2 position-relative" data-id="${task.id}">
                      <img src="${task.avatar || 'https://randomuser.me/api/portraits/men/32.jpg'}" class="avatar me-2" alt="avatar">

                      <div class="flex-grow-1 pe-5"> <!-- gives space for buttons -->
                        <div class="d-flex justify-content-between align-items-start">
                          <strong class="todo-title text-truncate" style="max-width: 220px; display: inline-block;
                          data-bs-toggle="tooltip"
                                  data-bs-placement="top"
                                  title="${task.title}"
                          ">
                            ${task.title}
                          </strong>
                        </div>
                        <div class="text-muted small">
                          Anonymous • <i class="bi bi-clock me-1"></i> ${formatDate(task.updated_at)}
                        </div>
                      </div>

                      <div class="position-absolute top-0 end-0 me-2 mt-1 d-flex">
                        <button class="btn btn-sm btn-outline-secondary me-1 edit-task-btn" data-id="${task.id}">
                          <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger delete-task-btn">
                          <i class="bi bi-trash"></i>
                        </button>
                      </div>
                    </div>

                `;

                if(task.task_status == 'todo'){
                    todoTaskList.innerHTML += html; 
                }
                if(task.task_status == 'work'){
                    workTaskList.innerHTML += html; 
                }
                if(task.task_status == 'done'){
                    doneList.innerHTML += html; 
                }
                

            });
        })
        .catch(err => console.error(err));
    }

    fetchTask();

    $(document).on('click', '.edit-task-btn', function () {
          const id = $(this).data("id");
          if (!id) {
            alert("No task ID found!");
            return;
          }

          $('#task-detail-modals').modal('show');

          fetch(`/todos/${id}`)
            .then(res => res.json())
            .then(task => {
              console.log(task);
              $('input[name="name"]').val(task.data.title);
              $('input[name="id"]').val(task.data.id);
              $('select[name="status"]').val(task.data.task_status);
            })
            .catch(err => console.error('Error fetching task:', err));
    });


    document.getElementById("editTaskForm").addEventListener("submit", async (e) => {
      e.preventDefault();

      const id = document.getElementsByName("id")[0].value;
      const title = document.getElementsByName("name")[0].value.trim();
      const status = document.getElementsByName("status")[0].value;

      if (!title) return alert("Task title cannot be empty");
      if (title.length > 50) return alert("Task title cannot exceed 50 characters");
      if (!/^[A-Za-z0-9 ]+$/.test(title)) return alert("Only letters, numbers, and spaces allowed");
      if (/^\d+$/.test(title)) return alert("Task title cannot be only numbers");

      try {
        const res = await fetch(`/todos/${id}`, {
          method: "PUT",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token
          },
          body: JSON.stringify({ title, task_status: status })
        });

        const data = await res.json();
        if (data.status === "success") {
          alert("Task updated successfully!");
          $('#task-detail-modals').modal('hide');
          fetchTask();
        } else {
          alert(data.message || "Failed to update task");
        }
      } catch (err) {
        console.error(err);
        alert("An error occurred while updating task.");
      }
    });


    document.querySelectorAll(".add-task-btn").forEach(button => {
        button.addEventListener("click", function() {
            const parentCard = this.closest(".new-task-card-todo, .new-task-card-work, .new-task-card-done");
            const input = parentCard.querySelector(".new-task-input");
            const taskText = input.value.trim();
            const column = parentCard.dataset.column; 

            if(!taskText) return alert("Please enter a task");
                if (taskText.length > 50) {
                alert("Task title cannot exceed 50 characters");
                return;
                }

                const validPattern = /^[A-Za-z0-9 ]+$/;
                if (!validPattern.test(taskText)) {
                alert("Task title can only contain letters, numbers, and spaces (no special characters)");
                return;
                }

                if (/^\d+$/.test(taskText)) {
                    alert("Task title cannot contain only numbers");
                    return;
                }


            fetch("/todos", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token
                },
                body: JSON.stringify({ title: taskText, column: column , task_status: column})
            })
            .then(res => res.json())
            .then(data => {
                    input.value = "";
                    alert("Task Created Successfully");
                    fetchTask();
                
            })
            .catch(err => console.error(err));
        });
    });


    document.addEventListener("click", function(e){
      if(e.target.closest(".delete-task-btn")){
        const card = e.target.closest(".todo-card");
        const id = card.dataset.id;
          const confirmed = confirm("Are you sure you want to delete this task?");
          if (!confirmed) return;

        fetch(`/todos/${id}`, {
          method: "DELETE",
          headers: {
            "X-CSRF-TOKEN": token
          }
        })
        .then(res => res.json())
        .then(data => {
          if(data.status == "success"){
            alert("Task Deleted Successfully");
            fetchTask();

          }
        })
        .catch(err => console.error(err));
      }
    });

});
