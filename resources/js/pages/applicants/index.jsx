import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
  if (!value) return '-';
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return '-';
  return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusLabel(value) {
  if (!value) return 'New';
  return String(value).replace(/_/g, ' ').replace(/^./, (m) => m.toUpperCase());
}

export default function RootApplicantsIndex() {
  const pageTitle = 'Applicants';
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(false);
  const [query, setQuery] = useState('');

  useEffect(() => {
    document.title = pageTitle;
  }, []);

  useEffect(() => {
    const controller = new AbortController();

    async function loadApplicants() {
      setLoading(true);
      try {
        const res = await fetch('/api/applicants?limit=5000', {
          method: 'GET',
          credentials: 'same-origin',
          headers: { Accept: 'application/json' },
          signal: controller.signal,
        });

        if (!res.ok) {
          throw new Error(`Applicants load failed (${res.status})`);
        }

        const payload = await res.json();
        setItems(Array.isArray(payload?.data) ? payload.data : []);
      } catch (err) {
        if (err.name !== 'AbortError') {
          console.error(err);
          setItems([]);
        }
      } finally {
        setLoading(false);
      }
    }

    loadApplicants();
    return () => controller.abort();
  }, []);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    if (!q) return items;

    return items.filter((item) => {
      const fullName = item.full_name || [item.first_name, item.middle_name, item.last_name].filter(Boolean).join(' ');
      return [
        fullName,
        item.email,
        item.phone,
        item.status,
        item.job_posting?.title,
      ]
        .filter(Boolean)
        .join(' ')
        .toLowerCase()
        .includes(q);
    });
  }, [items, query]);

  return (
    <div className="page-content">
      <div className="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h1 className="mb-0">{pageTitle}</h1>
          <small className="text-muted">Manage all applicants</small>
        </div>
        <a href="/applicants/create" className="btn btn-primary btn-sm">
          <i className="bi bi-person-plus me-1"></i>Add Applicant
        </a>
      </div>

      <div className="card page-card">
        <div className="card-body">
          <div className="row g-2 mb-3">
            <div className="col-md-6">
              <input
                type="text"
                className="form-control"
                placeholder="Search applicants"
                value={query}
                onChange={(e) => setQuery(e.target.value)}
              />
            </div>
          </div>

          <div className="table-responsive">
            <table className="table align-middle">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Applied</th>
                  <th>Status</th>
                  <th>Job Posting</th>
                  <th className="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                {loading ? (
                  <tr>
                    <td colSpan="7" className="text-center py-4 text-muted">Loading applicants...</td>
                  </tr>
                ) : filtered.length === 0 ? (
                  <tr>
                    <td colSpan="7" className="text-center py-4 text-muted">No applicants found.</td>
                  </tr>
                ) : (
                  filtered.map((item) => {
                    const name = item.full_name || [item.first_name, item.middle_name, item.last_name].filter(Boolean).join(' ') || '-';
                    return (
                      <tr key={item.id}>
                        <td>{name}</td>
                        <td>{item.email || '-'}</td>
                        <td>{item.phone || '-'}</td>
                        <td>{formatDate(item.applied_at)}</td>
                        <td><span className="badge bg-secondary">{statusLabel(item.status)}</span></td>
                        <td>{item.job_posting?.title || '-'}</td>
                        <td className="text-end">
                          <a href={`/applicants/${item.id}`} className="btn btn-sm btn-outline-primary me-1" title="View">
                            <i className="bi bi-eye"></i>
                          </a>
                          <a href={`/applicants/${item.id}/edit`} className="btn btn-sm btn-outline-secondary" title="Edit">
                            <i className="bi bi-pencil"></i>
                          </a>
                        </td>
                      </tr>
                    );
                  })
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  );
}
