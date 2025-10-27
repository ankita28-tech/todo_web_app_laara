@extends('layouts.app')

@section('title', 'To-Do List')

@section('content')
  <h3 class="mb-4">To-Do List</h3>

  <div class="row g-3">
    <div class="col-12 col-md-4">
      <div class="todo-column" data-column="todo-column">
        <div class="todo-header">
          <h5>To Do</h5>
          <button class="btn btn-sm btn-outline-primary new-task-todo">New Task</button>
        </div>

           <div class="task-list">
          </div>
     
        <div class="mt-3 new-task-card-todo" data-column="todo">
            <input type="text" class="form-control mb-2 new-task-input" placeholder="New Task">
            <button class="btn btn-primary btn-sm me-2 add-task-btn">Add</button>
            <button class="btn btn-secondary btn-sm cancel-task-btn">Cancel</button>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="todo-column" data-column="todo-work">
        <div class="todo-header">
          <h5>In Work</h5>
          <button class="btn btn-sm btn-outline-primary new-task-work">New Task</button>
        </div>
         <div class="work-task-list">
          </div>
        
         <div class="mt-3 new-task-card-work" data-column="work"> 
            <input type="text" class="form-control mb-2 new-task-input" placeholder="New Task">
            <button class="btn btn-primary btn-sm me-2 add-task-btn">Add</button>
            <button class="btn btn-secondary btn-sm cancel-task-btn">Cancel</button>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="todo-column" data-column="todo-done">
        <div class="todo-header">
          <h5>Done</h5>
          <button class="btn btn-sm btn-outline-primary new-task-done">New Task</button>
        </div>

        <div class="done-task-list">
        </div>

        <div class="mt-3 new-task-card-done" data-column="done">
            <input type="text" class="form-control mb-2 new-task-input" placeholder="New Task">
            <button class="btn btn-primary btn-sm me-2 add-task-btn">Add</button>
            <button class="btn btn-secondary btn-sm cancel-task-btn">Cancel</button>
        </div>
      </div>
    </div>


       <div class="modal modal-slide-in fade" id="task-detail-modals">
        <div class="modal-dialog sidebar-sm">
            <div class="modal-content pt-0">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Task</h5>
                </div>
                <div class="modal-body flex-grow-1">
                    <div>
                        <form id="editTaskForm" class="d-flex flex-column justify-content-between">
                            <input type="hidden" name="id" value="">
                            <div class="row">
                                <div class="form-group mb-2 col-md-12">
                                    <label class="form-label required">Task Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter Task Name"/>
                                </div>
                            </div>

                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <label for="status" class="form-label fw-semibold">
                                Status Name 
                              </label>
                              <select id="status" class="form-select" name="status">
                                <option value="todo">To Do</option>
                                <option value="work">In Work</option>
                                <option value="done">Done</option>
                              </select>
                            </div>
                          </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-warning">Update</button>
                            </div>
                        </form>     
                      </div>
                      
                </div>
            </div>
        </div>
    </div>
  </div>
@endsection
