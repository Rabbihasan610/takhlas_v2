@props([
    'title' => 'Add New Item',
    'items' => [],
    'name' => 'items',
    'role' => 'default'
])

<div class="card my-4 shadow-lg border-light rounded">
    <div class="card-header text-white bg-primary">
        <h5 class="mb-0">{{ ucfirst($title) }}</h5>
    </div>
    <div class="card-body">
        <div class="skills-wrapper" data-role="{{ $role }}">
            @if (!empty($items))
                @foreach($items as $index => $item)
                    <div class="card shadow-sm mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="text-dark">{{ ucfirst($item['title']) }}</span>
                            <button class="btn btn-danger remove-skill" type="button" title="Remove Skill">✖</button>
                        </div>
                        <div class="card-body">
                            <div class="input-group mb-2">
                                <input
                                    type="text"
                                    name="{{ $name }}[{{ $index }}][title]"
                                    class="form-control"
                                    value="{{ $item['title'] }}"
                                    placeholder="Enter skill"
                                    aria-label="Enter skill"
                                >
                            </div>
                            <div class="input-group mb-2">
                                <input
                                    type="text"
                                    name="{{ $name }}[{{ $index }}][title_ar]"
                                    class="form-control"
                                    value="{{ $item['title_ar'] }}"
                                    placeholder="Enter skill in Arabic"
                                    aria-label="Enter skill in Arabic"
                                >
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        <button type="button" class="btn btn-outline-success add-skill" data-role="{{ $role }}">
            <i class="bi bi-plus-lg"></i> Add Skill
        </button>
    </div>
</div>

@once
    @push('script')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Add new skill functionality
            document.querySelectorAll(".add-skill").forEach(button => {
                button.addEventListener("click", function () {
                    const role = this.dataset.role;
                    const wrapper = document.querySelector(`.skills-wrapper[data-role="${role}"]`);
                    const index = wrapper.querySelectorAll(".card").length; // Calculate the index for new skill

                    const inputGroup = document.createElement("div");
                    inputGroup.className = "card shadow-sm mb-3";
                    inputGroup.innerHTML = `
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="text-dark">New Skill</span>
                            <button class="btn btn-danger remove-skill" type="button" title="Remove Skill">✖</button>
                        </div>
                        <div class="card-body">
                            <div class="input-group mb-2">
                                <input type="text" name="{{ $name }}[${index}][title]" class="form-control" placeholder="Enter new skill" aria-label="Enter new skill">
                            </div>
                            <div class="input-group mb-2">
                                <input type="text" name="{{ $name }}[${index}][title_ar]" class="form-control" placeholder="Enter new skill in Arabic" aria-label="Enter new skill in Arabic">
                            </div>
                        </div>
                    `;
                    wrapper.appendChild(inputGroup);
                });
            });

            // Remove skill functionality
            document.addEventListener("click", function (e) {
                if (e.target.classList.contains("remove-skill")) {
                    e.target.closest(".card").remove();
                }
            });
        });
    </script>
    @endpush
@endonce
