initResourceTable({
    resourcePath: 'courses',
    modalId: 'course-modal',
    colspan: 7,
    emptyTitle: 'No courses found',
    emptySubtitle: 'Try a different search term.',
    renderRow: (course, escapeHtml) => `
        <td>${course.id}</td>
        <td>${escapeHtml(course.name)}</td>
        <td>${escapeHtml(course.duration)}</td>
        <td>${Number(course.fee).toFixed(2)}</td>
        <td>${escapeHtml(course.difficulty)}</td>
        <td>${course.is_active ? 'Yes' : 'No'}</td>
        <td>
            <a href="/courses/${course.id}">View</a>
            <a href="/courses/${course.id}/edit">Edit</a>
            <button type="button" class="btn btn-danger" data-id="${course.id}" onclick="openDeleteModal(this)">Delete</button>
        </td>
    `,
});
