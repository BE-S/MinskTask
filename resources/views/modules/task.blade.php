<x-layout>
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card tasker-card">

                    <!-- Header -->
                    <div class="card-header-gradient d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-light text-dark badge-status">Просмотр</span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-4">

                        <!-- Title -->
                        <div class="mb-4">
                            <p data-input-name="title" class="mt-1 mb-0">{{ $task->title }}</p>
                        </div>

                        <hr class="text-muted">

                        <!-- Description -->
                        <div class="mb-4">
                            <span class="meta-label">Описание</span>
                            <div class="description-box mt-2">
                                <p data-input-name="description" class="mb-0 text-secondary">{{ $task->description }}</p>
                            </div>
                        </div>

                        <hr class="text-muted">

                        <div class="mb-4">
                            <span class="meta-label">Статус</span>
                            <div class="description-box mt-2">
                                <p data-input-name="status" class="mb-0 text-secondary">{{ $task->status }}</p>
                            </div>
                        </div>

                        <hr class="text-muted">

                        <!-- Dates Row -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <span class="meta-label">
                                    <i class="bi bi-calendar-plus me-1"></i>Создан
                                </span>
                                <div class="meta-value mt-1">
                                    {{ $task->created_at }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="meta-label">
                                    <i class="bi bi-calendar-check me-1"></i>Обновлён
                                </span>
                                <div class="meta-value mt-1">
                                    {{ $task->updated_at }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="card-footer bg-white border-0 px-4 py-3 d-flex gap-2 justify-content-between">
                        <div>
                            <a href="{{ route("task.index") }}" class="btn btn-primary">
                                <i class="bi bi-arrow-left me-1"></i>Назад
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-outline-primary ms-auto" data-bs-target="#changeTask" data-bs-toggle="modal">
                                <i class="bi bi-trash me-1"></i>Редактировать
                            </button>
                            <button type="button" class="btn btn-outline-danger ms-auto" data-bs-target="#removeTask" data-bs-toggle="modal">
                                <i class="bi bi-trash me-1"></i>Удалить
                            </button>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="changeTask" tabindex="-1" aria-labelledby="changeTask" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Редактировать задачу</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-fetch" action="{{ route("task.update", $task->id) }}" method="PUT">
                        <div class="mb-3 form-field">
                            <label class="col-form-label">Заголовок:</label>
                            <input type="text" class="form-control required" name="title">
                            <div class="error-message text-danger"></div>
                        </div>
                        <div class="mb-3 form-field">
                            <label class="col-form-label">Описание:</label>
                            <textarea class="form-control required" name="description"></textarea>
                            <div class="error-message text-danger"></div>
                        </div>
                        <div class="mb-3 form-field">
                            <label class="col-form-label">Статус:</label>
                            <select class="form-control" name="status">
                                @foreach($statuses as $status)
                                    <option>{{ $status }}</option>
                                @endforeach
                            </select>
                            <div class="error-message text-danger"></div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Обновить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="removeTask" tabindex="-1" aria-labelledby="removeTask" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Удаление задачи</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-fetch" action="{{ route("task.destroy", $task->id) }}" method="DELETE">
                        <div class="mb-3">
                            <p>Вы действительно хотите удалить задачу?</p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Удалить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout>
