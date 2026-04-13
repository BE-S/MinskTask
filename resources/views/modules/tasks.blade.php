
<x-layout>

    <div class="d-flex justify-content-center">
        <div class="d-flex flex-column align-items-stretch bg-white w-50" style="border: 1px solid #ecf4ff;">
            <div class="d-flex align-items-center p-3 link-dark text-decoration-none border-bottom justify-content-between">
                <form method="GET" action="{{ route("task.index") }}" class="form-get d-flex flex-row w-100 justify-content-center">
                    <div class="d-flex w-100">
                        <input class="form-control" type="text" name="query" value="{{ $query }}" placeholder="Поиск">
                        <button style="width: 6em" type="submit" class="btn btn-primary">Поиск</button>
                    </div>
                </form>
            </div>
            <div class="d-flex align-items-center p-3 link-dark text-decoration-none border-bottom justify-content-between">
                <h1 class="fs-5 fw-semibold">Список задач</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTask">Добавить задачу</button>
            </div>
            <div class="py-3 ps-3 border-bottom">
                <form class="form-get" action="{{ route("task.index") }}" method="GET">
                    @foreach($statuses as $statusName => $isActive)
                        <div>
                            <input type="checkbox" name="filters[status][]" value="{{ $statusName }}" id="flexCheck{{ $statusName }}" {{ $isActive ? "checked " : "" }}>
                            <label class="form-check-label" for="flexCheck{{ $statusName }}">
                                {{ $statusName }}
                            </label>
                        </div>
                    @endforeach

                    <button class="mt-2 btn btn-primary" type="submit">Фильтровать</button>
                </form>
            </div>
            <div class="list-group list-group-flush border-bottom scrollarea">
                @foreach($tasks as $task)
                    <a href="{{ route("task.show", $task->id ) }}" class=" position-relative list-group-item list-group-item-action py-4 lh-tight">
                        <div class="d-flex w-100 align-items-center justify-content-between">
                            <strong class="mb-1">{{ $task->title }}</strong>
                            <span style="bottom: 0; right: 17px" class="position-absolute rounded-pill px-1 border border-dark">{{ $task->status }}</span>
                            <small class="text-muted">{{ $task->created_at }}</small>
                        </div>
                    </a>
                @endforeach
            </div>

            {{ $tasks->links() }}
        </div>
    </div>

    <div class="modal fade" id="createTask" tabindex="-1" aria-labelledby="createTask" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Добавить задачу</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-fetch" action="{{ route("task.store") }}" method="POST">
                        <div class="mb-3 form-field">
                            <label for="recipient-name" class="col-form-label">Заголовок:</label>
                            <input type="text" class="form-control required" name="title">
                            <div class="error-message text-danger"></div>
                        </div>
                        <div class="mb-3 form-field">
                            <label for="message-text" class="col-form-label">Описание:</label>
                            <textarea class="form-control required" name="description"></textarea>
                            <div class="error-message text-danger"></div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Создать</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout>
