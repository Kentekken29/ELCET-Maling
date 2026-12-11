const appearanceControls = document.querySelectorAll('[data-appearance-option]');
const appearanceStatus = document.querySelector('[data-appearance-status]');
const systemColorScheme = window.matchMedia('(prefers-color-scheme: dark)');

const certificateSelectionRoot = document.querySelector('[data-certificate-selection]');

const archiveTabs = document.querySelector('[data-archive-tabs]');

if (archiveTabs) {
    const tabButtons = Array.from(archiveTabs.querySelectorAll('[data-archive-tab]'));
    const tabPanels = Array.from(archiveTabs.querySelectorAll('[data-archive-panel]'));
    const savedTab = window.sessionStorage.getItem('archive.activeTab');
    let activeTab = tabButtons.some((button) => button.dataset.archiveTab === savedTab)
        ? savedTab
        : 'certificates';

    const activateTab = (nextTab) => {
        activeTab = nextTab;

        tabButtons.forEach((button) => {
            const isActive = button.dataset.archiveTab === activeTab;

            button.setAttribute('aria-selected', String(isActive));
            button.tabIndex = isActive ? 0 : -1;
            button.classList.toggle('bg-accent', isActive);
            button.classList.toggle('text-accent-foreground', isActive);
            button.classList.toggle('font-medium', isActive);
            button.classList.toggle('text-muted-foreground', !isActive);
        });

        tabPanels.forEach((panel) => {
            panel.hidden = panel.dataset.archivePanel !== activeTab;
        });
    };

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            window.sessionStorage.setItem('archive.activeTab', button.dataset.archiveTab);
            activateTab(button.dataset.archiveTab);
        });
    });

    archiveTabs.addEventListener('keydown', (event) => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        const currentIndex = tabButtons.findIndex((button) => button.dataset.archiveTab === activeTab);
        const nextIndex = event.key === 'Home'
            ? 0
            : event.key === 'End'
                ? tabButtons.length - 1
                : (currentIndex + (event.key === 'ArrowRight' ? 1 : tabButtons.length - 1)) % tabButtons.length;

        tabButtons[nextIndex].focus();
        window.sessionStorage.setItem('archive.activeTab', tabButtons[nextIndex].dataset.archiveTab);
        activateTab(tabButtons[nextIndex].dataset.archiveTab);
    });

    activateTab(activeTab);
}

if (certificateSelectionRoot) {
    const storagePrefix = `certificates.selection.${certificateSelectionRoot.dataset.userId}`;
    const currentFilters = {
        search: certificateSelectionRoot.dataset.filterSearch,
        course_id: certificateSelectionRoot.dataset.filterCourse,
        issue_date: certificateSelectionRoot.dataset.filterIssueDate,
    };
    const filterSignature = JSON.stringify(currentFilters);
    const allMatchingTotal = Number(certificateSelectionRoot.dataset.filteredTotal);
    const rowCheckboxes = Array.from(certificateSelectionRoot.querySelectorAll('[data-certificate-row-selection]'));
    const selectAllCheckbox = certificateSelectionRoot.querySelector('[data-certificate-select-all]');
    const bulkBar = certificateSelectionRoot.querySelector('[data-certificate-bulk-bar]');
    const selectionCount = certificateSelectionRoot.querySelector('[data-certificate-selection-count]');
    let mode = window.sessionStorage.getItem(`${storagePrefix}.mode`) || 'none';
    let selectedIds = new Set((window.sessionStorage.getItem(`${storagePrefix}.ids`) || '').split(',').filter(Boolean));
    let excludedIds = new Set((window.sessionStorage.getItem(`${storagePrefix}.excluded`) || '').split(',').filter(Boolean));
    let selectedFilterSignature = window.sessionStorage.getItem(`${storagePrefix}.filters`);

    if (certificateSelectionRoot.dataset.clearSelection === 'true') {
        mode = 'none';
        selectedIds = new Set();
        excludedIds = new Set();
        selectedFilterSignature = null;
        window.sessionStorage.removeItem(`${storagePrefix}.mode`);
        window.sessionStorage.removeItem(`${storagePrefix}.ids`);
        window.sessionStorage.removeItem(`${storagePrefix}.excluded`);
        window.sessionStorage.removeItem(`${storagePrefix}.filters`);
    } else if (mode === 'filtered' && selectedFilterSignature !== filterSignature) {
        mode = 'none';
        selectedIds = new Set();
        excludedIds = new Set();
    }

    const persistSelection = () => {
        window.sessionStorage.setItem(`${storagePrefix}.mode`, mode);
        window.sessionStorage.setItem(`${storagePrefix}.ids`, Array.from(selectedIds).join(','));
        window.sessionStorage.setItem(`${storagePrefix}.excluded`, Array.from(excludedIds).join(','));
        window.sessionStorage.setItem(`${storagePrefix}.filters`, selectedFilterSignature || '');
    };

    const updateSelection = () => {
        rowCheckboxes.forEach((checkbox) => {
            const isSelected = mode === 'filtered'
                ? !excludedIds.has(checkbox.value)
                : selectedIds.has(checkbox.value);

            checkbox.checked = isSelected;
        });

        const selectedCount = mode === 'filtered'
            ? Math.max(0, allMatchingTotal - excludedIds.size)
            : selectedIds.size;
        const currentPageSelectedCount = rowCheckboxes.filter((checkbox) => checkbox.checked).length;
        const allVisibleSelected = rowCheckboxes.length > 0 && currentPageSelectedCount === rowCheckboxes.length;
        const someVisibleSelected = currentPageSelectedCount > 0 && !allVisibleSelected;

        selectAllCheckbox.checked = mode === 'filtered'
            ? excludedIds.size === 0
            : allVisibleSelected;
        selectAllCheckbox.indeterminate = mode === 'filtered'
            ? selectedCount > 0 && excludedIds.size > 0
            : someVisibleSelected;

        bulkBar.hidden = selectedCount === 0;
        bulkBar.classList.toggle('hidden', selectedCount === 0);
        selectionCount.textContent = mode === 'filtered'
            ? `${selectedCount} matching ${selectedCount === 1 ? 'certificate' : 'certificates'} selected`
            : `${selectedCount} ${selectedCount === 1 ? 'certificate' : 'certificates'} selected`;
    };

    const addHiddenField = (form, name, value) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        input.dataset.generatedSelection = 'true';
        form.append(input);
    };

    selectAllCheckbox.addEventListener('change', () => {
        if (selectAllCheckbox.checked) {
            mode = 'filtered';
            selectedFilterSignature = filterSignature;
            selectedIds.clear();
            excludedIds.clear();
        } else if (mode === 'filtered') {
            mode = 'none';
            selectedFilterSignature = null;
            selectedIds.clear();
            excludedIds.clear();
        } else {
            rowCheckboxes.forEach((checkbox) => selectedIds.delete(checkbox.value));
            mode = selectedIds.size > 0 ? 'ids' : 'none';
        }

        persistSelection();
        updateSelection();
    });

    rowCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', () => {
            if (mode === 'filtered') {
                if (checkbox.checked) {
                    excludedIds.delete(checkbox.value);
                } else {
                    excludedIds.add(checkbox.value);
                }
            } else if (checkbox.checked) {
                mode = 'ids';
                selectedIds.add(checkbox.value);
            } else {
                selectedIds.delete(checkbox.value);
                mode = selectedIds.size > 0 ? 'ids' : 'none';
            }

            persistSelection();
            updateSelection();
        });
    });

    certificateSelectionRoot.querySelectorAll('[data-certificate-bulk-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (mode === 'none') {
                event.preventDefault();
                return;
            }

            form.querySelectorAll('[data-generated-selection]').forEach((input) => input.remove());
            Object.entries(currentFilters).forEach(([name, value]) => {
                if (value) {
                    addHiddenField(form, name, value);
                }
            });

            if (mode === 'filtered' && selectedFilterSignature === filterSignature) {
                addHiddenField(form, 'all_filtered', '1');
                excludedIds.forEach((id) => addHiddenField(form, 'excluded_ids[]', id));
            } else {
                selectedIds.forEach((id) => addHiddenField(form, 'ids[]', id));
            }

            if (form.dataset.certificateBulkForm === 'archive') {
                const count = mode === 'filtered'
                    ? Math.max(0, allMatchingTotal - excludedIds.size)
                    : selectedIds.size;

                if (!window.confirm(`Archive ${count} ${count === 1 ? 'certificate' : 'certificates'}? You can restore them from Archive.`)) {
                    event.preventDefault();
                }
            }
        });
    });

    updateSelection();
}

const getAppearance = () => {
    const savedAppearance = window.localStorage.getItem('appearance');

    return ['light', 'dark', 'system'].includes(savedAppearance) ? savedAppearance : 'system';
};

const applyAppearance = (appearance) => {
    const darkMode = appearance === 'dark'
        || (appearance === 'system' && systemColorScheme.matches);

    document.documentElement.classList.toggle('dark', darkMode);
    document.documentElement.dataset.appearance = appearance;

    appearanceControls.forEach((control) => {
        control.setAttribute('aria-pressed', String(control.dataset.appearanceOption === appearance));
    });

    if (appearanceStatus) {
        appearanceStatus.textContent = `${appearance.charAt(0).toUpperCase()}${appearance.slice(1)} theme selected.`;
    }
};

applyAppearance(getAppearance());

appearanceControls.forEach((control) => {
    control.addEventListener('click', () => {
        const appearance = control.dataset.appearanceOption;

        window.localStorage.setItem('appearance', appearance);
        applyAppearance(appearance);
    });
});

systemColorScheme.addEventListener('change', () => {
    if (getAppearance() === 'system') {
        applyAppearance('system');
    }
});

const certificateFilters = document.querySelector('[data-certificate-filters]');

if (certificateFilters) {
    const certificateSearch = certificateFilters.querySelector('[data-certificate-search]');
    let searchTimeout;

    certificateFilters.querySelectorAll('[data-certificate-filter]').forEach((filter) => {
        filter.addEventListener('change', () => certificateFilters.requestSubmit());
    });

    certificateSearch.addEventListener('input', () => {
        window.clearTimeout(searchTimeout);
        searchTimeout = window.setTimeout(() => certificateFilters.requestSubmit(), 300);
    });
}

document.querySelectorAll('[data-inline-fee-form]').forEach((form) => {
    const feeDisplay = form.querySelector('[data-fee-display]');
    const feeEditor = form.querySelector('[data-fee-editor]');
    const feeInput = form.querySelector('[data-fee-input]');
    const editButton = form.querySelector('[data-fee-edit]');
    const feeActions = form.querySelector('[data-fee-actions]');
    const cancelButton = form.querySelector('[data-fee-cancel]');
    const originalFee = feeInput.value;

    editButton.addEventListener('click', () => {
        feeDisplay.hidden = true;
        feeEditor.hidden = false;
        editButton.hidden = true;
        editButton.setAttribute('aria-expanded', 'true');
        feeActions.hidden = false;
        feeInput.focus();
        feeInput.select();
    });

    cancelButton.addEventListener('click', () => {
        feeInput.value = originalFee;
        feeDisplay.hidden = false;
        feeEditor.hidden = true;
        editButton.hidden = false;
        editButton.setAttribute('aria-expanded', 'false');
        feeActions.hidden = true;
        editButton.focus();
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const input = toggle.parentElement.querySelector('[data-password-input]');
    const showIcon = toggle.querySelector('[data-password-show-icon]');
    const hideIcon = toggle.querySelector('[data-password-hide-icon]');

    toggle.addEventListener('click', () => {
        const isVisible = input.type === 'text';

        input.type = isVisible ? 'password' : 'text';
        toggle.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
        toggle.setAttribute('aria-pressed', String(!isVisible));
        showIcon.hidden = !isVisible;
        hideIcon.hidden = isVisible;
    });
});
