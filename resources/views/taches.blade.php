    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <form action="/taches" method="POST" class="d-flex">
                    @csrf
                    <input type="text" name="nom_tache" class="form-control" placeholder="Nom de la tache">
                    <input type="submit" value="Ajouter" class="btn btn-primary mx-3">
                </form>
            </div>
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <table class="table text-center table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                        <tr>
                            <td>{{ $task->nom_tache }}</td>
                            @if($task->done)
                            <td>
                                    faite
                            </td>
                            @else
                                <td>
                                    Pas faite
                                </td>
                            @endif
                            <td>
                                <button class="btn btn-sm btn-secondary">
                                    Modifier
                                </button>
                                <button class="btn btn-sm btn-danger">
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                       @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
