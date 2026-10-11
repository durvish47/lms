import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const escapeHtml = (value) => {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
};

const renderPlainText = (value) => {
    return escapeHtml(value).replace(/\n/g, '<br>');
};

document.addEventListener('alpine:init', () => {
    Alpine.data('assignmentGroupSearch', () => ({
        search: '',

        matches(group) {
            const normalizedSearch = this.search.trim().toLowerCase();

            if (!normalizedSearch) {
                return true;
            }

            return [group.name, group.organization]
                .filter(Boolean)
                .some((value) => String(value).toLowerCase().includes(normalizedSearch));
        },

        hasVisibleGroups() {
            return Array.from(this.$refs.cards?.querySelectorAll('[data-group-card]') ?? []).some((card) => {
                return card.offsetParent !== null;
            });
        },
    }));

    Alpine.data('moduleFormState', (initialChapterId = '', initialChapterModules = [], chapterModuleMap = {}, initialPositionOptions = [], initialSortOrder = 1, currentModuleId = null) => ({
        selectedChapterId: initialChapterId ? String(initialChapterId) : '',
        chapterModules: initialChapterModules,
        chapterModuleMap,
        positionOptions: initialPositionOptions,
        selectedSortOrder: Number(initialSortOrder) || 1,
        currentModuleId: currentModuleId ? Number(currentModuleId) : null,

        init() {
            window.addEventListener('module-chapter-changed', (event) => {
                const value = String(event?.detail?.value ?? '');
                this.setChapter(value);
            });

            if (this.selectedChapterId) {
                this.setChapter(this.selectedChapterId);
            }
        },

        setChapter(chapterId) {
            this.selectedChapterId = chapterId ? String(chapterId) : '';
            this.chapterModules = this.chapterModuleMap[this.selectedChapterId] ?? [];
            this.positionOptions = Array.from(
                { length: Math.max(1, this.chapterModules.length + 1) },
                (_, index) => index + 1,
            );

            if (! this.positionOptions.includes(this.selectedSortOrder)) {
                this.selectedSortOrder = this.positionOptions[0] ?? 1;
            }
        },

        chapterTitle() {
            const option = this.chapterModules?.[0]?.chapter_title ?? '';
            return option;
        },
    }));

    Alpine.data('quizFormState', (chapterOptionsByTopic = {}, initialTopicId = '', initialChapterId = '') => ({
        chapterOptionsByTopic,
        selectedTopicId: initialTopicId ? String(initialTopicId) : '',
        selectedChapterId: initialChapterId ? String(initialChapterId) : '',

        init() {
            if (!this.selectedTopicId) {
                this.selectedChapterId = '';
            }

            this.syncChapterOptions();

            window.addEventListener('quiz-topic-changed', (event) => {
                this.selectedTopicId = String(event?.detail?.value ?? '');
                this.selectedChapterId = '';
                this.syncChapterOptions();
            });
        },

        syncChapterOptions() {
            const options = this.chapterOptionsByTopic[this.selectedTopicId] ?? [];

            window.dispatchEvent(new CustomEvent('quiz-chapter-options-changed', {
                detail: {
                    options,
                    selected: this.selectedTopicId ? (this.selectedChapterId || '') : '',
                },
            }));
        },
    }));

    Alpine.data('groupBuilder', (trainers = [], learners = [], initialTrainerIds = [], initialLearnerIds = []) => ({
        trainers,
        learners,
        trainerSearch: '',
        learnerSearch: '',
        selectedTrainerIds: initialTrainerIds.map((id) => Number(id)),
        selectedLearnerIds: initialLearnerIds.map((id) => Number(id)),
        activeOrganizationId: null,

        init() {
            this.syncSelection();
        },

        normalizeIds(values) {
            return values.map((value) => Number(value)).filter((value) => Number.isFinite(value));
        },

        syncSelection() {
            this.selectedTrainerIds = this.normalizeIds(this.selectedTrainerIds);
            this.selectedLearnerIds = this.normalizeIds(this.selectedLearnerIds);

            const selectedTrainer = this.trainers.find((trainer) => {
                return this.selectedTrainerIds.includes(Number(trainer.id));
            });

            this.activeOrganizationId = selectedTrainer
                ? Number(selectedTrainer.organization_id)
                : null;

            if (this.activeOrganizationId === null) {
                this.selectedLearnerIds = [];
                return;
            }

            this.selectedTrainerIds = this.selectedTrainerIds.filter((trainerId) => {
                const trainer = this.trainers.find((item) => Number(item.id) === Number(trainerId));

                return trainer && Number(trainer.organization_id) === Number(this.activeOrganizationId);
            });

            this.selectedLearnerIds = this.selectedLearnerIds.filter((learnerId) => {
                const learner = this.learners.find((item) => Number(item.id) === Number(learnerId));

                return learner && Number(learner.organization_id) === Number(this.activeOrganizationId);
            });
        },

        matchesSearch(name, search) {
            const normalizedSearch = search.trim().toLowerCase();

            if (!normalizedSearch) {
                return true;
            }

            return String(name).toLowerCase().includes(normalizedSearch);
        },

        trainerVisible(trainer) {
            const trainerOrgId = Number(trainer.organization_id);
            const selectedTrainerId = Number(trainer.id);

            const matchesOrg = this.activeOrganizationId === null
                || trainerOrgId === Number(this.activeOrganizationId)
                || this.selectedTrainerIds.includes(selectedTrainerId);

            return matchesOrg && this.matchesSearch(trainer.name, this.trainerSearch);
        },

        learnerVisible(learner) {
            if (this.activeOrganizationId === null) {
                return false;
            }

            const learnerOrgId = Number(learner.organization_id);

            return learnerOrgId === Number(this.activeOrganizationId)
                && this.matchesSearch(learner.name, this.learnerSearch);
        },
    }));

    Alpine.data('moduleRichEditor', (initialValue = '') => ({
        initialValue,
        html: '',
        text: '',
        characters: 0,
        words: 0,
        savedRange: null,
        importError: '',

        init() {
            this.loadInitialValue();
            this.sync();
        },

        loadInitialValue() {
            const value = (this.initialValue ?? '').trim();

            if (!value) {
                return;
            }

            const hasHtmlTags = /<\/?[a-z][\s\S]*>/i.test(value);

            if (hasHtmlTags) {
                this.$refs.editor.innerHTML = value;
                return;
            }

            this.$refs.editor.innerText = value;
        },

        sync() {
            const editor = this.$refs.editor;
            const text = (editor.textContent ?? '').replace(/\u00a0/g, ' ').trim();
            const html = this.hasMeaningfulContent() ? editor.innerHTML : '';

            this.text = text;
            this.html = html;
            this.characters = text.length;
            this.words = text === '' ? 0 : text.split(/\s+/).length;
            this.$refs.input.value = html;
        },

        hasMeaningfulContent() {
            const editor = this.$refs.editor;
            const text = (editor.textContent ?? '').replace(/\u00a0/g, ' ').trim();

            if (text !== '') {
                return true;
            }

            return Boolean(editor.querySelector('img, blockquote, ul, ol, pre, hr, table, h1, h2, h3, h4, h5, h6, a, figure, video, audio'));
        },

        saveSelection() {
            const selection = window.getSelection();

            if (!selection || selection.rangeCount === 0) {
                return;
            }

            const range = selection.getRangeAt(0);

            if (!this.$refs.editor.contains(range.commonAncestorContainer)) {
                return;
            }

            this.savedRange = range.cloneRange();
        },

        restoreSelection() {
            const selection = window.getSelection();

            if (!selection) {
                return null;
            }

            selection.removeAllRanges();

            if (this.savedRange) {
                selection.addRange(this.savedRange);
                return this.savedRange;
            }

            const range = document.createRange();
            range.selectNodeContents(this.$refs.editor);
            range.collapse(false);
            selection.addRange(range);
            return range;
        },

        insertNode(node) {
            this.$refs.editor.focus();
            const range = this.restoreSelection();

            if (!range) {
                this.$refs.editor.appendChild(node);
                this.sync();
                return;
            }

            range.deleteContents();
            range.insertNode(node);
            range.setStartAfter(node);
            range.collapse(true);
            this.savedRange = range.cloneRange();
            this.saveSelection();
            this.sync();
        },

        format(command, value = null) {
            this.$refs.editor.focus();
            document.execCommand(command, false, value);
            this.sync();
        },

        createLink() {
            const url = window.prompt('Enter the link URL');

            if (!url) {
                return;
            }

            this.format('createLink', url);
        },

        insertHorizontalRule() {
            const rule = document.createElement('hr');
            this.insertNode(rule);
        },

        openWordPicker() {
            this.importError = '';
            this.$refs.wordInput?.click();
        },

        async handleWordSelected(event) {
            const file = event?.target?.files?.[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            this.importError = '';

            try {
                const html = await this.uploadWordDocument(file);
                this.insertHtml(html);
            } catch (error) {
                this.importError = error?.message || 'Unable to import the Word document.';
            }
        },

        insertHtml(html) {
            if (!html) {
                return;
            }

            this.$refs.editor.focus();
            const range = this.restoreSelection();

            if (!range) {
                this.$refs.editor.insertAdjacentHTML('beforeend', html);
                this.sync();
                return;
            }

            const fragment = range.createContextualFragment(html);
            range.deleteContents();
            range.insertNode(fragment);
            range.collapse(false);
            this.savedRange = range.cloneRange();
            this.saveSelection();
            this.sync();
        },

        async uploadWordDocument(file) {
            const formData = new FormData();
            formData.append('document', file);

            const response = await fetch('/module-media/documents', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                const validationMessage = data?.errors?.document?.[0] ?? data?.message;
                throw new Error(validationMessage || 'Word import failed.');
            }

            return data.html || '';
        },

        clearFormatting() {
            this.$refs.editor.innerHTML = '';
            this.sync();
        },

        hasContent() {
            return this.html.trim().length > 0;
        },
    }));

    Alpine.data('studyAiChat', ({
        indexUrl,
        storeUrl,
        clearUrl,
        initialTopics = [],
        initialTopic = null,
        initialMessages = [],
    }) => ({
        indexUrl,
        storeUrl,
        clearUrl,
        topics: initialTopics,
        topic: initialTopic,
        selectedTopicId: initialTopic ? String(initialTopic.id) : '',
        messages: initialMessages,
        question: '',
        loadingTopic: false,
        thinking: false,
        submitting: false,
        error: '',

        init() {
            if (!this.selectedTopicId && this.topics.length) {
                this.selectedTopicId = String(this.topics[0].id);
                this.topic = this.topics[0];
            }
        },

        async loadTopic() {
            if (!this.selectedTopicId) {
                return;
            }

            this.loadingTopic = true;
            this.error = '';

            try {
                const response = await fetch(`${this.indexUrl}?topic_id=${encodeURIComponent(this.selectedTopicId)}`, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error('Unable to load topic.');
                }

                const data = await response.json();
                this.topic = data.topic;
                this.messages = data.messages ?? [];
                if (data?.topic?.id) {
                    this.selectedTopicId = String(data.topic.id);
                }
                window.history.replaceState({}, '', `${this.indexUrl}?topic_id=${encodeURIComponent(this.selectedTopicId)}`);
                this.scrollToBottom();
            } catch (error) {
                this.error = error?.message || 'Unable to load this topic.';
            } finally {
                this.loadingTopic = false;
            }
        },

        async sendQuestion() {
            const message = this.question.trim();

            if (!message || !this.selectedTopicId || this.submitting) {
                return;
            }

            this.submitting = true;
            this.thinking = true;
            this.error = '';

            const optimistic = {
                id: `pending-${Date.now()}`,
                role: 'user',
                body: message,
                rendered_body: renderPlainText(message),
                created_label: 'Just now',
                pending: true,
            };

            this.messages = [...this.messages, optimistic];
            this.question = '';
            this.scrollToBottom();

            try {
                const formData = new FormData();
                formData.append('topic_id', this.selectedTopicId);
                formData.append('message', message);

                const response = await fetch(this.storeUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok) {
                    this.messages = this.messages.filter((item) => item.id !== optimistic.id);
                    this.messages = [...this.messages, data.user_message, data.assistant_message].filter(Boolean);
                    this.scrollToBottom();
                    return;
                }

                this.messages = this.messages.filter((item) => item.id !== optimistic.id);
                this.messages = [...this.messages, data.user_message, data.assistant_message].filter(Boolean);
                const validationError = Object.values(data?.errors ?? {})
                    .flat()
                    .filter(Boolean)[0];

                this.error = validationError || (!data?.assistant_message ? (data?.error || 'The assistant could not answer that request.') : '');
                this.scrollToBottom();
            } catch (error) {
                this.messages = this.messages.filter((item) => item.id !== optimistic.id);
                this.error = error?.message || 'Unable to reach the AI assistant.';
            } finally {
                this.thinking = false;
                this.submitting = false;
            }
        },

        async clearChat() {
            if (this.submitting || this.loadingTopic) {
                return;
            }

            if (!this.selectedTopicId) {
                return;
            }

            if (!window.confirm('Clear the current study chat for this topic?')) {
                return;
            }

            this.error = '';

            try {
                const formData = new FormData();
                formData.append('topic_id', this.selectedTopicId);
                formData.append('_method', 'DELETE');

                const response = await fetch(this.clearUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    this.error = data?.message || data?.error || 'Unable to clear the chat.';
                    return;
                }

                this.messages = [];
                this.question = '';
                this.scrollToBottom();
            } catch (error) {
                this.error = error?.message || 'Unable to clear the chat.';
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messages;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },
    }));

    Alpine.data('groupChatState', ({
        initialMessages = [],
        messagesUrl,
        sendUrl,
        currentUserId,
    }) => ({
        messagesUrl,
        sendUrl,
        currentUserId: Number(currentUserId),
        messages: initialMessages,
        draft: '',
        sending: false,
        refreshing: false,
        error: '',
        pollingHandle: null,
        pendingId: null,
        lastMessageId: initialMessages.length ? Number(initialMessages[initialMessages.length - 1].id) : 0,

        init() {
            this.scrollToBottom();
            this.pollingHandle = window.setInterval(() => {
                this.refresh();
            }, 4500);

            window.addEventListener('beforeunload', () => {
                if (this.pollingHandle) {
                    window.clearInterval(this.pollingHandle);
                }
            });
        },

        async refresh() {
            if (this.refreshing) {
                return;
            }

            this.refreshing = true;

            try {
                const response = await fetch(`${this.messagesUrl}?after_id=${encodeURIComponent(this.lastMessageId)}`, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const incoming = data.messages ?? [];

                if (incoming.length) {
                    this.messages = [...this.messages, ...incoming];
                    this.lastMessageId = Number(data.latest_id ?? incoming[incoming.length - 1].id ?? this.lastMessageId);
                    this.scrollToBottom();
                }
            } catch (error) {
                this.error = error?.message || this.error;
            } finally {
                this.refreshing = false;
            }
        },

        async sendMessage() {
            if (this.sending) {
                return;
            }

            const form = this.$refs.form;
            const attachmentField = this.$refs.attachment;
            const text = this.draft.trim();
            const file = attachmentField?.files?.[0] ?? null;

            if (!text && !file) {
                this.error = 'Add a message or attach a PDF/image.';
                return;
            }

            this.sending = true;
            this.error = '';

            const pendingMessage = {
                id: `pending-${Date.now()}`,
                sender_id: this.currentUserId,
                sender_name: 'You',
                body: text,
                rendered_body: text ? renderPlainText(text) : '',
                attachment_original_name: file?.name ?? null,
                attachment_url: null,
                is_image: file ? file.type.startsWith('image/') : false,
                pending: true,
                created_label: 'Sending...',
            };

            this.messages = [...this.messages, pendingMessage];
            this.scrollToBottom();

            try {
                const formData = new FormData(form);
                const response = await fetch(this.sendUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json().catch(() => ({}));

                this.messages = this.messages.filter((message) => message.id !== pendingMessage.id);

                if (!response.ok) {
                    if (data?.message) {
                        this.messages = [...this.messages, data.message];
                        this.lastMessageId = Number(data.message.id ?? this.lastMessageId);
                    }

                    const validationError = Object.values(data?.errors ?? {})
                        .flat()
                        .filter(Boolean)[0];

                    this.error = validationError || data?.message || data?.error || 'Unable to send the message.';
                    return;
                }

                if (data.message) {
                    this.messages = [...this.messages, data.message];
                    this.lastMessageId = Number(data.message.id ?? this.lastMessageId);
                    this.scrollToBottom();
                } else {
                    await this.refresh();
                }

                this.draft = '';
                attachmentField.value = '';
            } catch (error) {
                this.messages = this.messages.filter((message) => message.id !== pendingMessage.id);
                this.error = error?.message || 'Unable to send the message.';
            } finally {
                this.sending = false;
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messages;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },
    }));
});

Alpine.start();
