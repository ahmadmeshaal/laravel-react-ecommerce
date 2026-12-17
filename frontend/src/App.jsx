import { useEffect, useState } from 'react';
import api from './api.js';

export default function App() {
  const [products, setProducts] = useState([]);
  const [categories, setCategories] = useState([]);
  const [stats, setStats] = useState(null);
  const [error, setError] = useState('');

  async function refresh() {
    try {
      const [productResponse, categoryResponse, dashboardResponse] = await Promise.all([
        api.get('/products'), api.get('/categories'), api.get('/dashboard'),
      ]);
      setProducts(productResponse.data.data || productResponse.data);
      setCategories(categoryResponse.data.data || categoryResponse.data);
      setStats(dashboardResponse.data);
      setError('');
    } catch {
      setError('Could not reach Laravel. Start the API and check VITE_API_URL.');
    }
  }

  useEffect(() => { refresh(); }, []);

  async function addProduct(event) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    try {
      await api.post('/products', form, { headers: { 'Content-Type': 'multipart/form-data' } });
      event.currentTarget.reset();
      refresh();
    } catch { setError('Please check the product fields and image.'); }
  }

  async function editPrice(product) {
    const newPrice = window.prompt('Enter the new price', product.price);
    if (newPrice === null || newPrice.trim() === '' || Number(newPrice) < 0) return;
    await api.put(`/products/${product.id}`, { price: Number(newPrice) });
    refresh();
  }

  async function removeProduct(id) {
    if (!window.confirm('Delete this product?')) return;
    await api.delete(`/products/${id}`);
    refresh();
  }

  const latestOrders = stats?.latest_orders?.data || stats?.latest_orders || [];

  return <main>
    <header><div><p>BEGINNER STORE</p><h1>Shop dashboard</h1></div><span>Laravel + React</span></header>
    {error && <p className="error">{error}</p>}
    {stats && <section className="stats">{[
      ['Users', stats.total_users], ['Categories', stats.total_categories], ['Products', stats.total_products],
      ['Orders', stats.total_orders], ['Revenue', `JD ${Number(stats.total_revenue).toFixed(2)}`],
    ].map(([label, value]) => <article key={label}><span>{label}</span><b>{value}</b></article>)}</section>}

    <section className="panel"><h2>Add a product</h2><form onSubmit={addProduct}>
      <input name="name" placeholder="Product name" required />
      <input name="price" type="number" min="0" step="0.01" placeholder="Price" required />
      <input name="stock" type="number" min="0" placeholder="Stock" required />
      <select name="category_id"><option value="">Choose a category</option>{categories.map(c => <option value={c.id} key={c.id}>{c.name}</option>)}</select>
      <input name="image" type="file" accept="image/*" />
      <button>Add product</button>
    </form></section>

    <section><h2>Categories</h2><ul>{categories.map(category => <li key={category.id}>{category.name}</li>)}</ul></section>
    <section><h2>Products</h2><div className="grid">{products.map(product => <article className="product" key={product.id}>
      {product.image_url && <img src={product.image_url} alt="" />}
      <div><small>{product.category?.name || 'No category'}</small><h3>{product.name}</h3>
        <p>JD {Number(product.price).toFixed(2)} · stock {product.stock}</p>
        <button onClick={() => editPrice(product)}>Edit price</button> <button onClick={() => removeProduct(product.id)}>Delete</button>
      </div>
    </article>)}</div></section>

    <section><h2>Latest orders</h2><table><thead><tr><th>Customer</th><th>Status</th><th>Total</th></tr></thead><tbody>
      {latestOrders.map(order => <tr key={order.id}><td>{order.customer || 'Guest'}</td><td>{order.status}</td><td>JD {Number(order.total).toFixed(2)}</td></tr>)}
    </tbody></table></section>
  </main>;
}
