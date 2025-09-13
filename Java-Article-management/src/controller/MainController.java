package controller;

import dao.Database;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import model.Article;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;

public class MainController {

//    عناصری که در فایل fxml وارد کردیم
    @FXML
    private TableView<Article> tableView;

    @FXML
    private TableColumn<Article, Number> colNumber;

    @FXML
    private TableColumn<Article, String> colTitle;

    @FXML
    private TableColumn<Article, String> colContent;


    private ObservableList<Article> articles = FXCollections.observableArrayList();

    @FXML
    public void initialize() {
        colNumber.setCellValueFactory(cellData -> {
            return new javafx.beans.property.SimpleIntegerProperty(tableView.getItems().indexOf(cellData.getValue()) + 1);
        });
        colTitle.setCellValueFactory(cellData -> new javafx.beans.property.SimpleStringProperty(cellData.getValue().getTitle()));
        colContent.setCellValueFactory(cellData -> new javafx.beans.property.SimpleStringProperty(cellData.getValue().getContent()));

        //     ستون ها بر اساس عرض صفحه عرض میگیرن
        tableView.setColumnResizePolicy(TableView.CONSTRAINED_RESIZE_POLICY);

        onLoad();
    }


    @FXML
    private void onLoad() {
        articles.clear();
        try (Connection conn = Database.getConnection()) {
            ResultSet rs = conn.createStatement().executeQuery("SELECT * FROM articles");
            while (rs.next()) {
                articles.add(new Article(rs.getInt("id"), rs.getString("title"), rs.getString("content")));
            }
            tableView.setItems(articles);
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void onAdd() {

        TextInputDialog titleDialog = new TextInputDialog();
        titleDialog.setTitle("Add Article");
        titleDialog.setHeaderText(null);
        titleDialog.setContentText("Article Title:");
        titleDialog.showAndWait().ifPresent(title -> {
            TextInputDialog contentDialog = new TextInputDialog();
            contentDialog.setTitle("Add Article");
            contentDialog.setHeaderText(null);
            contentDialog.setContentText("Article Content:");
            contentDialog.showAndWait().ifPresent(content -> {
                try (Connection conn = Database.getConnection()) {
                    PreparedStatement ps = conn.prepareStatement("INSERT INTO articles (title, content) VALUES (?, ?)");
                    ps.setString(1, title);
                    ps.setString(2, content);
                    ps.executeUpdate();
                    onLoad(); // بعد از افزودن مقاله، لیست را بروز کن
                } catch (Exception e) {
                    e.printStackTrace();
                }
            });
        });
    }

    @FXML
    private void onDelete() {
        Article selected = tableView.getSelectionModel().getSelectedItem();  /* مقاله که کاربر انتخاب کرد را بگیر */
        if (selected != null) {
            try (Connection conn = Database.getConnection()) {
                PreparedStatement ps = conn.prepareStatement("DELETE FROM articles WHERE id = ?");
                ps.setInt(1, selected.getId());
                ps.executeUpdate();
                onLoad(); // بعد از حذف، لیست را بروز کن
            } catch (Exception e) {
                e.printStackTrace();
            }
        } else {
            // اگر هیچ مقاله‌ای انتخاب نشده، می‌توان پیغام داد
            Alert alert = new Alert(Alert.AlertType.WARNING);
            alert.setTitle("Warning");
            alert.setHeaderText(null);
            alert.setContentText("Please select an article to delete.");
            alert.showAndWait();
        }
    }


    @FXML
    private void onUpdate() {
        Article selected = tableView.getSelectionModel().getSelectedItem();

        if (selected == null) {
            Alert alert = new Alert(Alert.AlertType.WARNING);
            alert.setTitle("Warning");
            alert.setHeaderText(null);
            alert.setContentText("Please select an article to update.");
            alert.showAndWait();
            return;
        }

        TextInputDialog titleDialog = new TextInputDialog(selected.getTitle());
        titleDialog.setTitle("Update Article");
        titleDialog.setHeaderText(null);
        titleDialog.setContentText("New Title:");

        titleDialog.showAndWait().ifPresent(newTitle -> {
            TextInputDialog contentDialog = new TextInputDialog(selected.getContent());
            contentDialog.setTitle("Update Article");
            contentDialog.setHeaderText(null);
            contentDialog.setContentText("New Content:");

            contentDialog.showAndWait().ifPresent(newContent -> {
                try (Connection conn = Database.getConnection()) {
                    PreparedStatement ps = conn.prepareStatement("UPDATE articles SET title = ?, content = ? WHERE id = ?");
                    ps.setString(1, newTitle);
                    ps.setString(2, newContent);
                    ps.setInt(3, selected.getId());
                    ps.executeUpdate();
                    onLoad();
                } catch (Exception e) {
                    e.printStackTrace();
                }
            });
        });
    }

}
