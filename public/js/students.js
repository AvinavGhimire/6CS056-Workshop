initResourceTable({
    resourcePath: 'students',
    modalId: 'student-modal',
    emptyTitle: 'No students found',
    emptySubtitle: 'Try a different search term.',
    renderCard: (student, escapeHtml) => `
        <div class="resource-card bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-semibold text-slate-900">${escapeHtml(student.name)}</h3>
                <p class="text-sm text-slate-500 mt-1 truncate">${escapeHtml(student.email)}</p>
                <div class="flex items-center justify-between mt-4 text-xs">
                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 font-medium text-blue-700">
                        ID #${student.id}
                    </span>
                    <span class="text-slate-600 font-medium">
                        Phone: ${escapeHtml(student.phone)}
                    </span>
                </div>
            </div>
            <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-100">
                <div class="flex items-center gap-2">
                    <a href="/students/${student.id}" class="px-3 py-1.5 rounded-md border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition">View</a>
                    <a href="/students/${student.id}/edit" class="px-3 py-1.5 rounded-md bg-blue-600 text-xs font-medium text-white hover:bg-blue-700 transition">Edit</a>
                </div>
                <button type="button" data-id="${student.id}" onclick="openDeleteModal(this)" class="px-3 py-1.5 rounded-md border border-red-200 bg-red-50 text-xs font-medium text-red-600 hover:bg-red-100 transition cursor-pointer">Delete</button>
            </div>
        </div>
    `,
});
