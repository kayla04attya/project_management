<div>
    <div class="card mb-4">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">
                <div class="col-md-5">
                    <input wire:model="form.name" type="text" class="form-control" placeholder="Skill name" required>
                </div>
                <div class="col-md-5">
                    <input wire:model="form.description" type="text" class="form-control" placeholder="Description">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="submit">
                        {{ $form['id'] ? 'Update' : 'Add' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skills as $skill)
                        <tr>
                            <td>{{ $skill->name }}</td>
                            <td>{{ $skill->description }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" wire:click="edit({{ $skill->id }})">Edit</button>
                                <button class="btn btn-sm btn-danger" wire:click="delete({{ $skill->id }})">Del</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">No data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
