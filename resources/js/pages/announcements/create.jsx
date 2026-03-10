import React, { useEffect, useState } from 'react';

function todayIsoDate() {
    return new Date().toISOString().slice(0, 10);
}

export default function RootAnnouncementsCreate() {
    const pageTitle = 'Add Announcement';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        title: '',
        content: '',
        priority: 'normal',
        publish_date: todayIsoDate(),
        expiry_date: '',
        is_published: false,
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    const onChange = (e) => {
        const { name, value, type, checked } = e.target;
        setForm((prev) => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('title', form.title || '');
        payload.append('content', form.content || '');
        payload.append('priority', form.priority || 'normal');
        payload.append('publish_date', form.publish_date || '');
        payload.append('expiry_date', form.expiry_date || '');
        if (form.is_published) payload.append('is_published', '1');

        try {
            const res = await fetch('/announcements', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/announcements';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save announcement.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action="/announcements" method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="title" className="form-label">Title <span className="text-danger">*</span></label>
                            <input type="text" name="title" id="title" className="form-control" value={form.title} onChange={onChange} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="content" className="form-label">Content</label>
                            <textarea name="content" id="content" className="form-control" rows="6" value={form.content} onChange={onChange}></textarea>
                        </div>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label htmlFor="priority" className="form-label">Priority</label>
                                <select name="priority" id="priority" className="form-select" value={form.priority} onChange={onChange}>
                                    <option value="low">Low</option>
                                    <option value="normal">Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="publish_date" className="form-label">Publish Date</label>
                                <input type="date" name="publish_date" id="publish_date" className="form-control" value={form.publish_date} onChange={onChange} />
                            </div>
                        </div>
                        <div className="mb-3 mt-3">
                            <label htmlFor="expiry_date" className="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" id="expiry_date" className="form-control" value={form.expiry_date} onChange={onChange} />
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_published" id="is_published" className="form-check-input" checked={form.is_published} onChange={onChange} />
                            <label htmlFor="is_published" className="form-check-label">Published (visible to users)</label>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Announcement'}</button>
                            <a href="/announcements" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
