<template>
  <p style="margin-top:10px;" >{{ answers }}</p>
  <h1> Student data by vue js   </h1>
  <form  @submit.prevent="savepost" >
  <input type="text" v-model="form.title" placeholder=" student name " >
  <br/>
  <input type="text" v-model="form.email" placeholder=" Email " >
  <br/>
 <input type="text" v-model="form.phone" placeholder=" Phone " >
 <br/>
 <input type="file" @change="handlefileupload" ref="imagefile" >
 <br/>

 <button type="submit">{{ editmode ? 'Update' : 'Submit'  }}</button> 

  </form>

  <div v-if="answers">
  <table class="table table-striped">
    <tr v-for="(answer ,index) in answers" >
      
      <td>  {{ answer.id }} </td>
      <td>  {{ answer.name }} </td>
      <td>  {{ answer.email }} </td>
      <td>  {{ answer.phone }} </td>
      <td @click="editPost(answer)"> Edit </td>
      <td @click="deletepost(answer.id)"  > Delete </td> 
    </tr>
    </table>
  </div>


</template>

<script>
import axios from "axios";
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

export default {
  name: "App",
  data() {
    return {
      answers: {},
      form:{
             title:'',
             email:'',
             phone:'',
             image: null
           },
      editmode:false,
      editid:null     
    }
  },
  methods: {
    async getAnswer() {
      const { data } = await axios.get('http://localhost/laravel-vue/laravalvue5/post');
      this.answers = data;     
    },

   handlefileupload(event){
      this.form.image=event.target.files[0];      
   },

   async savepost(){
     const formData = new FormData();
     formData.append('title', this.form.title);
     formData.append('email', this.form.email);
     formData.append('phone', this.form.phone);

     if(this.form.image){
                formData.append('image', this.form.image);                
            }
      if(this.editmode){
                formData.append('mode','edit');
                await axios.post(`http://localhost/laravel-vue/laravalvue5/editpost/${this.editid}`,formData,{
                    headers:{
                        "Content-Type": "multipart/form-data"
                    }
                });
                this.editmode = false;
            }else{
                await axios.post('http://localhost/laravel-vue/laravalvue5/postaddedit',formData,{
                    headers:{
                        "Content-Type": "multipart/form-data"
                    }
                });
            }
      this.form = {
                title : '',
                email : '',
                phone : '',
                image: null
            }   
      this.$refs.imagefile.value = null; 
      this.getAnswer();

   },

    async editPost(answer){
            this.form={
                title: answer.name,
                email:answer.email,
                phone: answer.phone,
            };
            this.editid = answer.id;
            this.editmode = true;
        },

    async deletepost(id){
              await axios.post('http://localhost/laravel-vue/laravalvue5/deletepost/'+id,{
                    headers:{
                        "Content-Type": "multipart/form-data"
                    }
                });
          this.getAnswer();

    }
   

  },
  beforeMount() {
    this.getAnswer();
  },
};
</script>