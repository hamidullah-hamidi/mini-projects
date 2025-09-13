package model;

public class Article {
    private int id;
    private String title;
    private String content;

    public Article(int id, String title, String content){
        this.id = id;
        this.title = title;
        this.content = content;
    }

    //    getter بخاطر خواندن مقادیر
    public int getId(){ return id; }
    public String getTitle(){ return title; }
    public String getContent(){ return content; }

    //    setter بخاطر تغیر دادن مقادیر
    public void setId(int id){ this.id = id; }
    public void setTitle(String title){ this.title = title; }
    public void setContent(String content){ this.content = content; }

}






