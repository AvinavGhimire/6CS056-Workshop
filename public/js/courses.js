function difficultyBadgeClasses(difficulty) {
    switch (String(difficulty || '').toLowerCase()) {
        case 'easy':
            return 'bg-emerald-100 text-emerald-700';
        case 'medium':
            return 'bg-amber-100 text-amber-700';
        case 'hard':
            return 'bg-red-100 text-red-700';
        default:
            return 'bg-slate-100 text-slate-700';
    }
}

initResourceTable({
    resourcePath: 'courses',
    modalId: 'course-modal',
    emptyTitle: 'No courses found',
    emptySubtitle: 'Try a different search term.',
    renderCard: (course, escapeHtml) => {
        const badgeClasses = difficultyBadgeClasses(course.difficulty);
        const activeClasses = course.is_active
            ? 'bg-emerald-50 text-emerald-700'
            : 'bg-slate-100 text-slate-500';
        const activeLabel = course.is_active ? 'Active' : 'Inactive';
        const description = course.description || 'No description provided.';

        return `
            <div class="resource-card bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-base font-semibold text-slate-900">${escapeHtml(course.name)}</h3>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium ${activeClasses}">
                            ${activeLabel}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1 line-clamp-2">${escapeHtml(description)}</p>
                    <div class="flex items-center justify-between mt-4 text-xs">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-medium ${badgeClasses}">
                            ${escapeHtml(course.difficulty)}
                        </span>
                        <span class="text-slate-600 font-medium">
                            ${escapeHtml(course.duration)} wks &bull; Rs. ${Number(course.fee).toFixed(2)}
                        </span>
                    </div>
                </div>
                <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-100">
                    <div class="flex items-center gap-2">
                        <a href="/courses/${course.id}" class="px-3 py-1.5 rounded-md border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition">View</a>
                        <a href="/courses/${course.id}/edit" class="px-3 py-1.5 rounded-md bg-blue-600 text-xs font-medium text-white hover:bg-blue-700 transition">Edit</a>
                    </div>
                    <button type="button" data-id="${course.id}" onclick="openDeleteModal(this)" class="px-3 py-1.5 rounded-md border border-red-200 bg-red-50 text-xs font-medium text-red-600 hover:bg-red-100 transition cursor-pointer">Delete</button>
                </div>
            </div>
        `;
    },
});
