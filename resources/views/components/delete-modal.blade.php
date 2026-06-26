@props(['action', 'title' => 'Deletar Conteúdo', 'message' => 'Tem certeza que deseja deletar este conteúdo? Esta ação não pode ser desfeita.'])

<button type="button"
        onclick="showDeleteModal('{{ $action }}', '{{ $title }}', '{{ $message }}')"
        {{ $attributes }}>
    <i class="fas fa-trash mr-1"></i>Deletar
</button>
