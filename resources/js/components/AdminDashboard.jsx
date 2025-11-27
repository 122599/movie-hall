import { useState, useEffect, useRef } from "react";
import axios from "axios";
import { useNavigate } from "react-router-dom";
import { toast } from "react-hot-toast";

const ENTITIES = {
  MOVIES: 'movies',
  USERS: 'users'
};

export default function AdminDashboard() {
  const navigate = useNavigate();
  const firstInputRef = useRef(null);

  const [currentEntity, setCurrentEntity] = useState(ENTITIES.MOVIES);
  const [items, setItems] = useState([]);
  const [showModal, setShowModal] = useState(false);
  const [isEditing, setIsEditing] = useState(false);
  const [currentId, setCurrentId] = useState(null);
  const [form, setForm] = useState({
    title: "",
    description: "",
    imageUrl: "",
    ticket_price: "",
    total_seats: "",
    available_seats: "",
    show_time: "",
    name: "",
    email: "",
    password: "",
    is_admin: false,
    type: "Movie",
  });
  const [loading, setLoading] = useState(false);
  const [fetchLoading, setFetchLoading] = useState(true);
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");


  useEffect(() => {
    fetchItems();
  }, [currentEntity]);

  // Auto-submit when all required fields are filled
  useEffect(() => {
    if (currentEntity === ENTITIES.MOVIES && !isEditing) {
      const isFormComplete = form.title &&
                            form.description &&
                            form.imageUrl &&
                            form.ticket_price &&
                            form.total_seats &&
                            form.available_seats &&
                            form.show_time;

      if (isFormComplete && !loading) {
        // Auto-submit after a short delay to avoid too frequent submissions
        const timeoutId = setTimeout(() => {
          handleSubmit({ preventDefault: () => {} });
        }, 1000);

        return () => clearTimeout(timeoutId);
      }
    }
  }, [form, currentEntity, isEditing, loading]);

  const isValidImageUrl = (url) => /^https?:\/\/.+/i.test(url);

  const fetchItems = async () => {
    setFetchLoading(true);
    try {
      const response = await axios.get(`/api/${currentEntity}`);
      if (currentEntity === ENTITIES.MOVIES) {
        setItems(response.data.map((m) => ({ ...m, type: "Movie" })));
      } else {
        setItems(response.data);
      }
    } catch (err) {
      console.error("Fetch error:", err);
      toast.error(`Failed to load ${currentEntity}`);
    } finally {
      setFetchLoading(false);
    }
  };

  const handleChange = (e) => {
    const { name, value } = e.target;
    setForm((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError("");
    setSuccess("");

    const endpoint = `/api/${currentEntity}`;

    try {
      let data = {};
      if (currentEntity === ENTITIES.MOVIES) {
        if (!isValidImageUrl(form.imageUrl)) {
          setError("❌ Please enter a valid image URL starting with http:// or https://");
          setLoading(false);
          return;
        }
        data = {
          title: form.title,
          description: form.description,
          image: form.imageUrl,
          ticket_price: parseInt(form.ticket_price),
          total_seats: parseInt(form.total_seats),
          available_seats: parseInt(form.available_seats),
          show_time: form.show_time,
          is_active: true,
        };
      } else {
        data = {
          name: form.name,
          email: form.email,
          password: form.password,
          is_admin: form.is_admin,
        };
      }

      if (isEditing) {
        await axios.put(`${endpoint}/${currentId}`, data);
        setSuccess(`✅ ${currentEntity.slice(0, -1)} updated successfully!`);
      } else {
        await axios.post(endpoint, data);
        setSuccess(`✅ ${currentEntity.slice(0, -1)} added successfully!`);
      }

      resetForm();
      setShowModal(false);
      fetchItems();
    } catch (err) {
      const message =
        err.response?.data?.message ||
        err.message ||
        "Something went wrong. Please try again.";
      setError(message);
    } finally {
      setLoading(false);
    }
  };

  const handleDelete = (item) => {
    if (currentEntity === ENTITIES.MOVIES) {
      // Navigate to delete movie page
      window.location.href = `/admin/delete-movie/${item.id}`;
    } else {
      // For users, keep the toast confirmation
      const toastId = toast.custom(
        (t) => (
          <div className="bg-white p-4 rounded-lg shadow-lg border border-gray-200 max-w-md">
            <p className="text-gray-800 mb-4 text-sm md:text-base">
              Are you sure you want to delete <strong>{item.name}</strong>?
            </p>
            <div className="flex justify-end space-x-2">
              <button
                className="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm md:text-base"
                onClick={() => toast.dismiss(t.id)}
                aria-label="Cancel deletion"
              >
                No
              </button>
              <button
                className="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm md:text-base"
                onClick={async () => {
                  toast.dismiss(t.id);
                  try {
                    await axios.delete(`/api/${currentEntity}/${item.id}`);
                    toast.success(`✅ ${currentEntity.slice(0, -1)} deleted successfully!`);
                    fetchItems();
                  } catch (err) {
                    console.error(err);
                    toast.error("Failed to delete user");
                  }
                }}
                aria-label={`Confirm deletion of ${item.name}`}
              >
                Yes
              </button>
            </div>
          </div>
        ),
        { duration: Infinity }
      );
    }
  };

  const handleEdit = (item) => {
    if (currentEntity === ENTITIES.MOVIES) {
      // Navigate to edit movie page
      window.location.href = `/admin/edit-movie/${item.id}`;
    } else {
      setForm({
        name: item.name,
        email: item.email,
        password: '',
        is_admin: item.is_admin,
      });
      setCurrentId(item.id);
      setIsEditing(true);
      setShowModal(true);
    }
  };

  const resetForm = () => {
    setForm({
      title: "",
      description: "",
      imageUrl: "",
      ticket_price: "",
      total_seats: "",
      available_seats: "",
      show_time: "",
      name: "",
      email: "",
      password: "",
      is_admin: false,
      type: "Movie",
    });
    setError("");
    setIsEditing(false);
    setCurrentId(null);
  };

  const openModal = () => {
    resetForm();
    setShowModal(true);
    setTimeout(() => {
      firstInputRef.current?.focus();
    }, 100);
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-gray-100 via-white to-gray-200 p-4 sm:p-6">
        <div className="max-w-7xl mx-auto">
          <h1 className="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-6 text-gray-800 drop-shadow-sm">
            Admin Dashboard
          </h1>

          <div className="flex space-x-4 mb-6">
            <button
              onClick={() => setCurrentEntity(ENTITIES.MOVIES)}
              className={`px-4 py-2 rounded-lg font-medium ${
                currentEntity === ENTITIES.MOVIES
                  ? 'bg-green-600 text-white'
                  : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
              }`}
            >
              Movies
            </button>
            <button
              onClick={() => setCurrentEntity(ENTITIES.USERS)}
              className={`px-4 py-2 rounded-lg font-medium ${
                currentEntity === ENTITIES.USERS
                  ? 'bg-green-600 text-white'
                  : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
              }`}
            >
              Users
            </button>
          </div>

          {success && (
            <div className="mb-4 p-3 rounded-lg bg-green-100 text-green-700 border border-green-300 text-sm sm:text-base">
              {success}
            </div>
          )}

          <button
            className="bg-green-600 hover:bg-green-700 transition-colors text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl shadow-md font-medium text-sm sm:text-base mb-6"
            onClick={openModal}
            aria-label={`Add new ${currentEntity.slice(0, -1)}`}
          >
            ➕ Add New {currentEntity.slice(0, -1)}
          </button>

          {fetchLoading ? (
            <div className="flex justify-center items-center py-8">
              <div className="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-600"></div>
            </div>
          ) : items.length === 0 ? (
            <div className="text-center py-6 text-gray-500 text-sm sm:text-base">
              No movies found
            </div>
          ) : (
            <>
              {/* Desktop Table */}
              <div className="hidden sm:block bg-white shadow-lg rounded-lg overflow-hidden">
                <div className="overflow-x-auto">
                  <table className="w-full text-left border-collapse">
                    <thead className="bg-gray-100 text-gray-700 uppercase text-xs sm:text-sm">
                      <tr>
                        {currentEntity === ENTITIES.MOVIES ? (
                          <>
                            <th className="p-3 sm:p-4">Title</th>
                            <th className="p-3 sm:p-4">Description</th>
                            <th className="p-3 sm:p-4">Ticket Price</th>
                            <th className="p-3 sm:p-4">Type</th>
                            <th className="p-3 sm:p-4">Image</th>
                          </>
                        ) : (
                          <>
                            <th className="p-3 sm:p-4">Name</th>
                            <th className="p-3 sm:p-4">Email</th>
                            <th className="p-3 sm:p-4">Role</th>
                          </>
                        )}
                        <th className="p-3 sm:p-4">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      {items.map((item) => (
                        <tr
                          key={item.id}
                          className="border-t hover:bg-gray-50 transition"
                        >
                          <td className="p-3 sm:p-4 font-medium text-sm sm:text-base">
                            {item.title}
                          </td>
                          <td className="p-3 sm:p-4 truncate max-w-[120px] sm:max-w-[200px] text-sm sm:text-base">
                            {item.description}
                          </td>
                          <td className="p-3 sm:p-4 text-sm sm:text-base">KSh {item.ticket_price}</td>
                          <td className="p-3 sm:p-4 text-sm sm:text-base">{item.type}</td>
                          <td className="p-3 sm:p-4">
                            <img
                              src={item.image}
                              alt={item.title}
                              className="w-12 h-12 sm:w-16 sm:h-16 object-cover rounded-md"
                            />
                          </td>
                          <td className="p-3 sm:p-4 space-x-2">
                            <button
                              onClick={() => handleEdit(item)}
                              className="px-3 sm:px-4 py-1.5 sm:py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm transition-colors"
                              aria-label={`Edit ${item.title}`}
                            >
                              Edit
                            </button>
                            <button
                              onClick={() => handleDelete(item)}
                              className="px-3 sm:px-4 py-1.5 sm:py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm transition-colors"
                              aria-label={`Delete ${item.title}`}
                            >
                              Delete
                            </button>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>

              {/* Mobile Cards */}
              <div className="block sm:hidden space-y-4">
                {items.map((item) => (
                  <div
                    key={item.id}
                    className="bg-white border border-gray-200 rounded-lg shadow-sm p-4"
                  >
                    <div className="flex flex-col space-y-2">
                      <div className="flex items-center space-x-2">
                        <img
                          src={item.image}
                          alt={item.title}
                          className="w-12 h-12 object-cover rounded-md"
                        />
                        <h3 className="font-medium text-base">{item.title}</h3>
                      </div>
                      <p className="text-gray-700 text-sm truncate">
                        {item.description}
                      </p>
                      <p className="text-sm font-semibold text-gray-900">
                        Ticket Price: <span className="text-green-600">KSh {item.ticket_price}</span>
                      </p>
                      <p className="text-sm text-gray-700">Type: {item.type}</p>
                      <div className="flex space-x-2">
                        <button
                          onClick={() => handleEdit(item)}
                          className="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm transition-colors"
                          aria-label={`Edit ${item.title}`}
                        >
                          Edit
                        </button>
                        <button
                          onClick={() => handleDelete(item)}
                          className="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm transition-colors"
                          aria-label={`Delete ${item.title}`}
                        >
                          Delete
                        </button>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </>
          )}

          {showModal && (
            <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 transition-opacity duration-300">
              <div className="bg-white rounded-2xl shadow-2xl w-full sm:max-w-lg h-full sm:h-auto max-h-[90vh] overflow-y-auto p-4 sm:p-6 animate-fadeIn">
                <div className="flex justify-between items-center mb-4">
                  <h2 className="text-lg sm:text-xl md:text-2xl font-bold text-gray-800">
                    {isEditing ? `Edit ${currentEntity.slice(0, -1)}` : `Add New ${currentEntity.slice(0, -1)}`}
                  </h2>
                  <button
                    className="text-gray-500 hover:text-gray-700 text-xl sm:text-2xl"
                    onClick={() => setShowModal(false)}
                    aria-label="Close modal"
                    disabled={loading}
                  >
                    &times;
                  </button>
                </div>
                <form onSubmit={handleSubmit}>
                  <div className="space-y-4">
                    {currentEntity === ENTITIES.MOVIES ? (
                      <>
                        <input
                          name="type"
                          value={form.type}
                          readOnly
                          className="w-full p-3 border rounded-lg bg-gray-100 text-sm sm:text-base"
                          aria-label="Item type"
                        />

                        <input
                          ref={firstInputRef}
                          name="title"
                          value={form.title}
                          onChange={handleChange}
                          placeholder="Title"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          aria-label="Movie title"
                        />

                        <textarea
                          name="description"
                          value={form.description}
                          onChange={handleChange}
                          placeholder="Description"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none resize-none h-24 text-sm sm:text-base"
                          required
                          aria-label="Movie description"
                        />


                        <input
                          name="imageUrl"
                          value={form.imageUrl}
                          onChange={handleChange}
                          placeholder="Image URL"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          aria-label="Movie image URL"
                        />


                        <input
                          name="ticket_price"
                          value={form.ticket_price}
                          onChange={handleChange}
                          placeholder="Ticket Price"
                          type="number"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          min="0"
                          aria-label="Ticket price"
                        />

                        <input
                          name="total_seats"
                          value={form.total_seats}
                          onChange={handleChange}
                          placeholder="Total Seats"
                          type="number"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          min="0"
                          aria-label="Total seats"
                        />

                        <input
                          name="available_seats"
                          value={form.available_seats}
                          onChange={handleChange}
                          placeholder="Available Seats"
                          type="number"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          min="0"
                          aria-label="Available seats"
                        />

                        <input
                          name="show_time"
                          value={form.show_time}
                          onChange={handleChange}
                          placeholder="Show Time"
                          type="datetime-local"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          aria-label="Show time"
                        />

                      </>
                    ) : (
                      <>
                        <input
                          ref={firstInputRef}
                          name="name"
                          value={form.name}
                          onChange={handleChange}
                          placeholder="Name"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          aria-label="User name"
                        />

                        <input
                          name="email"
                          value={form.email}
                          onChange={handleChange}
                          placeholder="Email"
                          type="email"
                          className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                          required
                          aria-label="User email"
                        />

                        {!isEditing && (
                          <input
                            name="password"
                            value={form.password}
                            onChange={handleChange}
                            placeholder="Password"
                            type="password"
                            className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none text-sm sm:text-base"
                            required={!isEditing}
                            aria-label="User password"
                          />
                        )}

                        <label className="flex items-center">
                          <input
                            name="is_admin"
                            type="checkbox"
                            checked={form.is_admin}
                            onChange={(e) => setForm(prev => ({ ...prev, is_admin: e.target.checked }))}
                            className="mr-2"
                          />
                          Admin
                        </label>
                      </>
                    )}

                    {error && (
                      <div className="p-3 rounded-lg bg-red-100 text-red-700 border border-red-300 text-sm sm:text-base">
                        {error}
                      </div>
                    )}
                  </div>

                  <div className="flex justify-end space-x-3 mt-6">
                    <button
                      type="button"
                      className="px-4 sm:px-5 py-2 sm:py-3 rounded-lg border border-gray-300 bg-gray-100 hover:bg-gray-200 text-sm sm:text-base"
                      onClick={() => setShowModal(false)}
                      disabled={loading}
                      aria-label="Cancel"
                    >
                      Cancel
                    </button>
                    <button
                      type="submit"
                      className="px-4 sm:px-5 py-2 sm:py-3 rounded-lg bg-green-600 hover:bg-green-700 text-white shadow-md font-medium text-sm sm:text-base flex items-center"
                      disabled={
                        loading ||
                        (currentEntity === ENTITIES.MOVIES ? (
                          !form.title ||
                          !form.description ||
                          !form.imageUrl ||
                          !form.ticket_price ||
                          !form.total_seats ||
                          !form.available_seats ||
                          !form.show_time
                        ) : (
                          !form.name ||
                          !form.email ||
                          (!isEditing && !form.password)
                        ))
                      }
                      aria-label={isEditing ? `Update ${currentEntity.slice(0, -1)}` : `Add ${currentEntity.slice(0, -1)}`}
                    >
                      {loading ? (
                        <div className="flex items-center">
                          <div className="animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-white mr-2"></div>
                          Saving...
                        </div>
                      ) : isEditing ? (
                        "Update"
                      ) : (
                        "Add"
                      )}
                    </button>
                  </div>
                </form>
              </div>
            </div>
          )}
        </div>
      </div>
  );
}