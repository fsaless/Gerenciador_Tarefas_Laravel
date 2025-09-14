@extends('templates/main_layout')

@section('content')
    <div class="container mb-3">
        <div class="row ">
            <div class="col">

                <div class="row align-items-center mb-4 search-container ">
                    <div class="col text-tarefas">
                        <h4>Tarefas</h4>
                    </div>



                    <div class="col-12 col-md-6 text-center">
                        <form action="{{ route('search_submit') }}" method="post">
                            @csrf
                            <div
                                class="d-flex flex-column flex-md-row search-elements justify-content-center align-items-center">
                                <input type="text" name="text_search" id="text_search" class="form-control mb-2 mb-md-0"
                                    placeholder="Pesquisar tarefa...">
                                <button class="btn btn-outline-primary ms-2"><i class="bi bi-search"></i></button>

                                <label class="mx-2 ms-4 align-self-center">Estado:</label>
                                <!-- Aparece somente em telas maiores -->
                                <select name="filter" id="filter" class="form-select mb-2 mb-md-0">
                                    <option value="{{ Crypt::encrypt('all') }}"
                                        @if (!empty($filter) && $filter == 'all') selected @endif>Todos</option>

                                    <option value="{{ Crypt::encrypt('new') }}"
                                        @if (!empty($filter) && $filter == 'new') selected @endif>Nova</option>

                                    <option value="{{ Crypt::encrypt('in_progress') }}"
                                        @if (!empty($filter) && $filter == 'in_progress') selected @endif>Em progresso</option>

                                    <option value="{{ Crypt::encrypt('cancelled') }}"
                                        @if (!empty($filter) && $filter == 'cancelled') selected @endif>Cancelada</option>

                                    <option value="{{ Crypt::encrypt('completed') }}"
                                        @if (!empty($filter) && $filter == 'completed') selected @endif>Concluído</option>

                                </select>
                            </div>
                        </form>
                    </div>

                    <div class="col text-end md-text-center ">
                        <a href="{{ route('new_task') }}" class="btn btn-primary"><i class="bi bi-plus-square me-2"></i>Nova
                            Tarefa</a>
                    </div>
                </div>



            </div>

            @if (count($tasks) != 0)
                <table class="table table-striped table-bordered " id="table_tasks" width="100%">
                    <thead class="table-primary">
                        <tr>
                            <th class="w-75">Tarefa</th>
                            <th class="text-center">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>



                    </tbody>
                </table>
            @else
                <p class="text-center opacity-50 mb-5 "> Não existe tarefas</p>
            @endif
        </div>
    </div>
    </div>



     <script>
        $(document).ready(function() {
            $('#table_tasks').DataTable({
                data: @json($tasks),
                columns: [{
                        data: 'task_name'
                    },
                    {
                        data: 'task_status',
                        className: 'text-center align-middle'
                    },
                    {
                        data: 'task_actions',
                        className: 'text-center align-middle'
                    }
                ],
                "paging": true, // Ativa a paginação
                "lengthMenu": [5, 10, 25, 50], // Opções para exibir 5, 10, 25 ou 50 entradas por página
                "pageLength": 4, // Exibe 5 itens por página por padrão
                "pagingType": "simple", // Paginação com "Anterior" e "Próximo" apenas
                "searching": false, // Desativa a pesquisa
                "lengthChange": false, // Desativa o controle de entradas por página
                "info": true, // Exibe a informação de paginação
                "language": {
                    "paginate": {
                        "previous": "Anterior", // Texto do botão "Anterior"
                        "next": "Próximo", // Texto do botão "Próximo"
                    },
                    "info": "Exibindo _START_ a _END_ de _TOTAL_ tarefas" // Customiza a informação de paginação
                },
                "dom": 'lfrtip' // Define a ordem dos controles de DataTables
            });
        });

         let filter = document.getElementById('filter');
        filter.addEventListener('change', () => {
            let value = filter.value;
            window.location.href = "{{ url('/filter') }}" + "/" + value;
        });
    </script>
@endsection
