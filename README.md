# MovieRecs – PHP Movie Recommendation System

A web-based platform where users can log in, browse movies, view details, rate films, write reviews, manage a watchlist, and receive personalized recommendations.

> Tools: **PHP**, **PostgreSQL**, **HTML/CSS**

## High-Level Overview
- Users can log in and maintain a session.
- Homepage displays movies, filterable by genre, popularity, or rating.
- Users can open a movie details page to see info, poster, genres, reviews, and rating.
- Movies can be added to a personal watchlist.
- Users can submit ratings and reviews.
- A profile page shows user info and profile picture.
- Recommendations are generated based on user activity.
- Workflow: Login → Browse Movies → View Details → Rate/Review → Watchlist → Logout

## Database (Core Tables)
- users: login credentials, email, profile picture
- movies: id, title, description, poster, release year
- genres: list of genres
- movie_genre: many-to-many relationship between movies and genres
- watchlists: movies saved by a user
- user_movie_ratings: numeric ratings submitted by users
- reviews: written comments for movies by users

## Backend Architecture (Modules)
### 1) Authentication
| File           | Description                                                                   |
| -------------- | ----------------------------------------------------------------------------- |
| **login.php**  | Authenticates users and starts a session using credentials from the database. |
| **logout.php** | Destroys session and redirects to homepage.                                   |
| **index.php**  | Homepage; checks session to display login status and movie content.           |

### 2) Database Layer
| File       | Description                                                                                                |
| ---------- | ---------------------------------------------------------------------------------------------------------- |
| **db.php** | Establishes connection to the PostgreSQL database using `pg_connect()`. Included in all major PHP scripts. |

### 3) Movie Fetching APIs
| File                          | Description                                                                        |
| ----------------------------- | ---------------------------------------------------------------------------------- |
| **fetch_movies.php**          | Returns movies dynamically based on `GET['action']` (all, trending, etc.) as JSON. |
| **fetch_movies_by_genre.php** | Fetches movies filtered by a specific genre (`GET['genre']`).                      |
| **fetch_top_movies.php**      | Retrieves highest-rated movies from database.                                      |
| **fetch_rated_movies.php**    | Returns movies rated by the logged-in user.                                        |
| **fetch_watchlist.php**       | Returns movies stored in the user's watchlist.                                     |
| **fetch_genres.php**          | Returns available genres for homepage filter buttons.                              |
| **fetch_user_info.php**       | Sends user details (username, email, profile image path) as JSON.                  |


### 4) User Profile & Images
| File                            | Description                                                                     |
| ------------------------------- | ------------------------------------------------------------------------------- |
| **profile.php**                 | Displays user profile, including profile picture and user details.              |
| **display_profile_picture.php** | Delivers the user's profile picture from filesystem or database to the browser. |
| **access_profile.php**          | Helper script used to fetch user-specific profile data.                         |

### 5) Movie Detail & Interaction
| File                     | Description                                                                      |
| ------------------------ | -------------------------------------------------------------------------------- |
| **movie_details.php**    | Full movie page: title, poster, genres, rating, reviews, and “Add to Watchlist”. |
| **add_to_watchlist.php** | Inserts selected movie into the user's watchlist.                                |
| **reviews.php**          | Displays existing reviews and handles new review submissions.                    |
| **recommendations.php**  | Generates personalized movie recommendations based on ratings/history.           |

## Image Storage (Not in repo)
| Folder             | Purpose                              |
| ------------------ | ------------------------------------ |
| `/user_pictures`   | Stores user profile photos.          |
| `/movies_pictures` | Stores movie posters and thumbnails. |

