import React, { useEffect, useState } from 'react';

function getAnnouncementIdFromPath() {
    const match = window.location.pathname.match(/\/announcements\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

export default function RootAnnouncementsEdit() {
    const pageTitle = 'Edit Announcement';
    const itemId = getAnnouncementIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        title: '',
        content: '',
        priority: 'normal',
        publish_date: '',
        expiry_date: '',
        is_published: false,
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadItem() {
            if (!itemId) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/announcements/${itemId}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const data = await res.json();
                setForm({
                    title: data?.title || '',
                    content: data?.content || '',
                    priority: data?.priority || 'normal',
                    publish_date: toIsoDate(data?.publish_date),
                    expiry_date: toIsoDate(data?.expiry_date),
                    is_published: Boolean(data?.is_published),
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load announcement.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadItem();
        return () => controller.abort();
    }, [itemId]);

    const onChange = (e) => {
        const { name, value, type, checked } = e.target;
        setForm((prev) => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!itemId) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('title', form.title || '');
        payload.append('content', form.content || '');
        payload.append('priority', form.priority || 'normal');
        payload.append('publish_date', form.publish_date || '');
        payload.append('expiry_date', form.expiry_date || '');
        if (form.is_published) payload.append('is_published', '1');

        try {
            const res = await fetch(`/announcements/${itemId}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/announcements';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update announcement.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action={itemId ? `/announcements/${itemId}` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="title" className="form-label">Title <span className="text-danger">*</span></label>
                            <input type="text" name="title" id="title" className="form-control" value={form.title} onChange={onChange} required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="content" className="form-label">Content</label>
                            <textarea name="content" id="content" className="form-control" rows="6" value={form.content} onChange={onChange} disabled={loading}></textarea>
                        </div>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label htmlFor="priority" className="form-label">Priority</label>
                                <select name="priority" id="priority" className="form-select" value={form.priority} onChange={onChange} disabled={loading}>
                                    <option value="low">Low</option>
                                    <option value="normal">Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="publish_date" className="form-label">Publish Date</label>
                                <input type="date" name="publish_date" id="publish_date" className="form-control" value={form.publish_date} onChange={onChange} disabled={loading} />
                            </div>
                        </div>
                        <div className="mb-3 mt-3">
                            <label htmlFor="expiry_date" className="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" id="expiry_date" className="form-control" value={form.expiry_date} onChange={onChange} disabled={loading} />
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_published" id="is_published" className="form-check-input" checked={form.is_published} onChange={onChange} disabled={loading} />
                            <label htmlFor="is_published" className="form-check-label">Published (visible to users)</label>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Announcement'}</button>
                            <a href="/announcements" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
