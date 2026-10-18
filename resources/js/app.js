import './bootstrap';

import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;

Alpine.start();

const taskBoard = document.querySelector('[data-task-board]');

if (taskBoard) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const laneStatus = {
        todo: 'not_started',
        in_progress: 'in_progress',
        in_review: 'waiting_review',
        done: 'approved',
    };
    const laneForStatus = {
        not_started: 'todo',
        in_progress: 'in_progress',
        needs_revision: 'in_progress',
        waiting_review: 'in_review',
        approved: 'done',
    };
    let draggedIssue = null;
    let toastTimer;

    const announce = (message, isError = false) => {
        const announcement = taskBoard.querySelector('[data-board-announcement]');
        const toast = taskBoard.querySelector('[data-board-toast]');
        announcement.textContent = message;
        toast.textContent = message;
        toast.classList.toggle('border-red-200', isError);
        toast.classList.toggle('text-red-800', isError);
        toast.classList.remove('hidden');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.add('hidden'), 3500);
    };

    const updateCounts = () => {
        taskBoard.querySelectorAll('.issue-column').forEach((column) => {
            const count = column.querySelector('[data-column-count]');
            count.textContent = column.querySelectorAll('[data-task-card]').length;
        });
    };

    const restoreIssue = (issue) => {
        if (issue.nextSibling && issue.nextSibling.parentNode === issue.parent) {
            issue.parent.insertBefore(issue.element, issue.nextSibling);
        } else {
            issue.parent.append(issue.element);
        }
        issue.element.dataset.status = issue.status;
        issue.element.dataset.lane = issue.lane;
        const statusControl = issue.element.querySelector('[data-status-control]');
        if (statusControl) statusControl.value = issue.status;
        updateCounts();
    };

    const updateStatus = async (card, status, previousState) => {
        const payload = { status };
        if (previousState.status === 'approved' && status !== 'approved') {
            const reason = window.prompt('Why are you reopening this completed issue?');
            if (!reason?.trim()) {
                restoreIssue(previousState);
                return false;
            }
            payload.reopen_reason = reason.trim();
        }

        try {
            const response = await fetch(card.dataset.statusUrl, {
                method: 'PATCH',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || 'Could not update this issue. Please try again.');
            }

            const newLane = laneForStatus[result.status];
            const newList = taskBoard.querySelector(`[data-task-list][data-lane="${newLane}"]`);
            if (newList && card.parentElement !== newList) newList.append(card);
            card.dataset.status = result.status;
            card.dataset.lane = newLane;
            const statusControl = card.querySelector('[data-status-control]');
            if (statusControl) statusControl.value = result.status;
            updateCounts();
            announce(result.message || 'Issue status updated.');
            return true;
        } catch (error) {
            restoreIssue(previousState);
            announce(error.message || 'Could not update this issue. Please try again.', true);
            return false;
        }
    };

    taskBoard.querySelectorAll('[data-task-list]').forEach((list) => {
        Sortable.create(list, {
            group: 'kontribusiku-issues',
            animation: 140,
            handle: '.task-drag-handle',
            draggable: '[data-task-card]',
            filter: 'a, select, option, input, button:not(.task-drag-handle)',
            preventOnFilter: false,
            ghostClass: 'issue-card-ghost',
            dragClass: 'issue-card-dragging',
            onStart(event) {
                draggedIssue = {
                    element: event.item,
                    parent: event.from,
                    nextSibling: event.item.nextSibling,
                    status: event.item.dataset.status,
                    lane: event.item.dataset.lane,
                };
            },
            onMove(event) {
                taskBoard.querySelectorAll('.issue-column').forEach((column) => column.classList.remove('issue-column-target'));
                event.to.closest('.issue-column')?.classList.add('issue-column-target');
                return true;
            },
            async onEnd(event) {
                taskBoard.querySelectorAll('.issue-column').forEach((column) => column.classList.remove('issue-column-target'));
                updateCounts();
                if (!draggedIssue) return;

                const issue = draggedIssue;
                draggedIssue = null;
                const destinationLane = event.to.dataset.lane;
                const destinationStatus = laneStatus[destinationLane];
                if (!destinationStatus || destinationLane === issue.lane) return;
                await updateStatus(event.item, destinationStatus, issue);
            },
        });
    });

    taskBoard.querySelectorAll('[data-status-control]').forEach((control) => {
        control.addEventListener('change', async () => {
            const card = control.closest('[data-task-card]');
            const previousState = {
                element: card,
                parent: card.parentElement,
                nextSibling: card.nextSibling,
                status: card.dataset.status,
                lane: card.dataset.lane,
            };
            const selectedStatus = control.value;
            if (selectedStatus === previousState.status) return;
            await updateStatus(card, selectedStatus, previousState);
        });
    });
}
