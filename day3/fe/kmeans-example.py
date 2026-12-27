import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler


points = [
    [10, 8], [11, 9], [10, 10], [12, 9], [11, 11],
    [50, 45], [52, 47], [51, 48], [53, 46], [54, 49],
    [90, 85], [92, 87], [91, 89], [93, 86], [94, 88],
]

# Scaling keeps one feature from dominating the distance calculation.
scaler = StandardScaler()
scaled_points = scaler.fit_transform(points)

model = KMeans(n_clusters=3, random_state=42, n_init=10)
labels = model.fit_predict(scaled_points)
centers = model.cluster_centers_

print("Cluster assigned to each point:")
for point, label in zip(points, labels):
    print(point, "-> cluster", label)

print("\nScaled cluster centers:")
for cluster, center in enumerate(centers):
    print("Cluster", cluster, ":", center)

plt.scatter(
    [point[0] for point in points],
    [point[1] for point in points],
    c=labels,
    cmap="viridis",
)

# Convert scaled centers back to the original scale for plotting.
inverse_centers = scaler.inverse_transform(centers)

plt.scatter(
    [center[0] for center in inverse_centers],
    [center[1] for center in inverse_centers],
    marker="X",
    s=250,
    c="red",
    label="Centroids",
)
plt.xlabel("Feature 1")
plt.ylabel("Feature 2")
plt.title("K-Means Clustering")
plt.legend()
plt.savefig("kmeans-clusters.png")
print("\nPlot saved as kmeans-clusters.png")
